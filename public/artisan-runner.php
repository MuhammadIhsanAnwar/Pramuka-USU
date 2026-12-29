<?php

declare(strict_types=1);

use Symfony\Component\Process\Exception\LogicException as ProcessLogicException;
use Symfony\Component\Process\Exception\ProcessStartFailedException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

$projectRoot = dirname(__DIR__);
$runnerPin = getenv('ARTISAN_RUNNER_PIN');

if ($runnerPin === false || $runnerPin === '') {
    $environmentPath = $projectRoot.'/.env';
    $environmentContents = is_readable($environmentPath) ? file_get_contents($environmentPath) : false;

    if (is_string($environmentContents) && preg_match('/^[ \t]*ARTISAN_RUNNER_PIN[ \t]*=(.*)$/m', $environmentContents, $matches) === 1) {
        $runnerPin = trim($matches[1], " \t\"'");
    } else {
        $runnerPin = '';
    }
}

if (! is_string($runnerPin) || preg_match('/\A[0-9]{8,32}\z/D', $runnerPin) !== 1) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Artisan runner PIN is not configured. Set ARTISAN_RUNNER_PIN in the server environment.');
}

$updatePinRateLimit = static function (string $path, string $clientKey, ?bool $pinValid): array {
    $handle = fopen($path, 'c+');
    if ($handle === false || ! flock($handle, LOCK_EX)) {
        if (is_resource($handle)) {
            fclose($handle);
        }

        return ['ok' => false, 'retry_after' => 0];
    }

    $contents = stream_get_contents($handle);
    if (! is_string($contents)) {
        flock($handle, LOCK_UN);
        fclose($handle);

        return ['ok' => false, 'retry_after' => 0];
    }

    $rateLimits = $contents !== '' ? json_decode($contents, true) : [];
    if (! is_array($rateLimits)) {
        flock($handle, LOCK_UN);
        fclose($handle);

        return ['ok' => false, 'retry_after' => 0];
    }

    $now = time();

    foreach ($rateLimits as $key => $entry) {
        $expiresAt = is_array($entry)
            ? max((int) ($entry['window_until'] ?? 0), (int) ($entry['locked_until'] ?? 0))
            : 0;
        if ($expiresAt <= $now) {
            unset($rateLimits[$key]);
        }
    }

    $entry = $rateLimits[$clientKey] ?? [];
    $entry = is_array($entry) ? $entry : [];
    if ($entry === []) {
        $entry = ['attempts' => 0, 'window_until' => $now + 300, 'locked_until' => 0];
    }
    $retryAfter = max(0, (int) ($entry['locked_until'] ?? 0) - $now);

    if ($retryAfter === 0 && $pinValid === false) {
        if ((int) ($entry['window_until'] ?? 0) <= $now) {
            $entry = ['attempts' => 0, 'window_until' => $now + 300, 'locked_until' => 0];
        }

        $entry['attempts'] = (int) ($entry['attempts'] ?? 0) + 1;
        if ($entry['attempts'] >= 5) {
            $entry['attempts'] = 0;
            $entry['locked_until'] = $now + 300;
            $retryAfter = 300;
        }

        $rateLimits[$clientKey] = $entry;
    } elseif ($retryAfter === 0 && $pinValid === true) {
        unset($rateLimits[$clientKey]);
    } elseif ($retryAfter === 0 && isset($rateLimits[$clientKey])) {
        $rateLimits[$clientKey] = $entry;
    }

    $encoded = json_encode($rateLimits);
    $writeSucceeded = is_string($encoded) && rewind($handle) && ftruncate($handle, 0);
    if ($writeSucceeded) {
        $written = fwrite($handle, $encoded);
        $writeSucceeded = $written === strlen($encoded) && fflush($handle);
    }

    flock($handle, LOCK_UN);
    fclose($handle);

    return ['ok' => $writeSucceeded, 'retry_after' => $retryAfter];
};

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");

ini_set('display_errors', '0');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

session_name('artisan_runner_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && strtolower((string) $_SERVER['HTTPS']) !== 'off',
    'httponly' => true,
    'samesite' => 'Strict',
]);

if (! session_start()) {
    http_response_code(503);
    exit('Unable to start a secure Artisan runner session.');
}

$runnerUrl = $_SERVER['SCRIPT_NAME'] ?? '/artisan-runner.php';
if (! is_string($runnerUrl) || $runnerUrl === '' || $runnerUrl[0] !== '/') {
    $runnerUrl = '/artisan-runner.php';
}

$csrfToken = $_SESSION['csrf_token'] ?? null;
if (! is_string($csrfToken) || $csrfToken === '') {
    $csrfToken = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $csrfToken;
}

$authenticatedAt = $_SESSION['authenticated_at'] ?? null;
$isAuthenticated = is_int($authenticatedAt) && $authenticatedAt > time() - 1800;
if (! $isAuthenticated) {
    unset($_SESSION['authenticated_at']);
}

$pageError = null;
$result = null;
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method !== 'GET' && $method !== 'POST') {
    http_response_code(405);
    header('Allow: GET, POST');
    $pageError = 'Metode request tidak didukung.';
} elseif ($method === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';

    if (! is_string($postedToken) || ! hash_equals($csrfToken, $postedToken)) {
        http_response_code(419);
        $pageError = 'Sesi tidak valid. Muat ulang halaman dan coba lagi.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'login') {
            $clientAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $rateLimitPath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'artisan-runner-rate-'.hash('sha256', $projectRoot).'.json';
            $rateLimitKey = hash('sha256', (string) $clientAddress);
            $rateLimit = $updatePinRateLimit($rateLimitPath, $rateLimitKey, null);

            if (! $rateLimit['ok']) {
                http_response_code(503);
                $pageError = 'Layanan pembatasan percobaan PIN tidak tersedia.';
            } elseif ($rateLimit['retry_after'] > 0) {
                http_response_code(429);
                $pageError = 'Terlalu banyak percobaan PIN. Coba lagi dalam beberapa menit.';
            } else {
                $submittedPin = $_POST['pin'] ?? '';
                $pinValid = is_string($submittedPin) && hash_equals($runnerPin, $submittedPin);
                $rateLimit = $updatePinRateLimit($rateLimitPath, $rateLimitKey, $pinValid);

                if (! $rateLimit['ok']) {
                    http_response_code(503);
                    $pageError = 'Layanan pembatasan percobaan PIN tidak tersedia.';
                } elseif ($rateLimit['retry_after'] > 0) {
                    http_response_code(429);
                    $pageError = 'Terlalu banyak percobaan PIN. Coba lagi dalam beberapa menit.';
                } elseif ($pinValid) {
                    session_regenerate_id(true);
                    $_SESSION['authenticated_at'] = time();
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    header('Location: '.$runnerUrl, true, 303);
                    exit;
                } else {
                    http_response_code(401);
                    $pageError = 'PIN tidak valid.';
                }
            }
        } elseif ($action === 'logout' && $isAuthenticated) {
            $_SESSION = [];
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: '.$runnerUrl, true, 303);
            exit;
        } elseif ($action === 'run' && $isAuthenticated) {
            $commands = [
                'migrate-status' => [
                    'label' => 'php artisan migrate:status',
                    'arguments' => ['migrate:status'],
                    'description' => 'Periksa status migration pada database.',
                ],
                'clear-cache' => [
                    'label' => 'php artisan optimize:clear',
                    'arguments' => ['optimize:clear'],
                    'description' => 'Bersihkan cache Laravel yang dioptimalkan.',
                ],
                'clear-config' => [
                    'label' => 'php artisan config:clear',
                    'arguments' => ['config:clear'],
                    'description' => 'Hapus cache konfigurasi Laravel.',
                ],
                'migrate' => [
                    'label' => 'php artisan migrate --force',
                    'arguments' => ['migrate', '--force'],
                    'description' => 'Terapkan migration database.',
                ],
            ];

            $commandKey = $_POST['command'] ?? '';
            if (! is_string($commandKey) || ! isset($commands[$commandKey])) {
                http_response_code(400);
                $pageError = 'Perintah tidak tersedia.';
            } elseif ($commandKey === 'migrate' && ($_POST['confirm_migrate'] ?? '') !== 'yes') {
                http_response_code(400);
                $pageError = 'Konfirmasi diperlukan untuk menjalankan migration.';
            } else {
                $command = $commands[$commandKey];
                $autoloadPath = $projectRoot.'/vendor/autoload.php';
                $artisanPath = $projectRoot.'/artisan';
                $exitCode = -1;
                $output = '';

                if (! is_file($autoloadPath) || ! is_file($artisanPath)) {
                    $output = 'Composer autoload or the Artisan entry point is missing.';
                } else {
                    require_once $autoloadPath;

                    try {
                        if (function_exists('set_time_limit')) {
                            set_time_limit(185);
                        }

                        $process = new Process(
                            array_merge([PHP_BINARY, $artisanPath], $command['arguments']),
                            $projectRoot,
                        );
                        $process->setTimeout(180);
                        $exitCode = $process->run();
                        $output = trim($process->getOutput()."\n".$process->getErrorOutput());
                    } catch (ProcessLogicException|ProcessStartFailedException|ProcessTimedOutException $exception) {
                        $processOutput = isset($process)
                            ? "\n".$process->getOutput()."\n".$process->getErrorOutput()
                            : '';
                        $output = trim($exception->getMessage().$processOutput);
                    }
                }

                if (strlen($output) > 100000) {
                    $output = substr($output, 0, 100000)."\n[Output dipotong.]";
                }

                $_SESSION['command_result'] = [
                    'label' => $command['label'],
                    'description' => $command['description'],
                    'exit_code' => $exitCode,
                    'output' => $output,
                ];
                header('Location: '.$runnerUrl, true, 303);
                exit;
            }
        } else {
            http_response_code(403);
            $pageError = 'Akses tidak diizinkan.';
        }
    }
}

$result = $_SESSION['command_result'] ?? null;
unset($_SESSION['command_result']);
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Artisan Runner</title>
    <style>
        :root { color-scheme: light; font-family: system-ui, sans-serif; background: #f1f5f9; color: #0f172a; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; padding: 2rem 1rem; }
        main { width: min(100%, 960px); margin: 0 auto; }
        header, section, article { background: #fff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.5rem; }
        header { margin-bottom: 1rem; }
        h1, h2, h3, p { margin-top: 0; }
        h1 { margin-bottom: .5rem; font-size: clamp(1.7rem, 5vw, 2.25rem); }
        h2 { font-size: 1.25rem; }
        .muted { color: #475569; line-height: 1.6; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; }
        article { display: flex; flex-direction: column; }
        article p { flex: 1; }
        code, pre { font-family: ui-monospace, monospace; }
        code { overflow-wrap: anywhere; }
        pre { max-height: 28rem; overflow: auto; white-space: pre-wrap; overflow-wrap: anywhere; background: #0f172a; color: #f8fafc; border-radius: .75rem; padding: 1rem; }
        label { display: block; margin: .75rem 0; }
        input[type="password"] { width: 100%; max-width: 24rem; padding: .75rem; border: 1px solid #94a3b8; border-radius: .5rem; }
        button { border: 0; border-radius: .5rem; background: #1d4ed8; color: #fff; cursor: pointer; font: inherit; font-weight: 600; padding: .7rem 1rem; }
        button.warning { background: #b45309; }
        .topline { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .error { border-color: #fecaca; background: #fef2f2; color: #991b1b; margin-bottom: 1rem; }
        .result { margin-top: 1rem; }
        .status { font-weight: 700; }
    </style>
</head>
<body>
<main>
    <header>
        <h1>Artisan Runner</h1>
        <p class="muted">Halaman terpisah dari panel admin. Halaman ini tidak memuat Laravel atau middleware web; setiap perintah dijalankan sebagai proses PHP CLI.</p>
    </header>

    <?php if ($pageError !== null) { ?>
        <section class="error" role="alert"><?= $escape($pageError) ?></section>
    <?php } ?>

    <?php if (! $isAuthenticated) { ?>
        <section>
            <h2>Akses dengan PIN</h2>
            <form method="post" action="<?= $escape($runnerUrl) ?>">
                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                <input type="hidden" name="action" value="login">
                <label for="pin">PIN</label>
                <input id="pin" name="pin" type="password" inputmode="numeric" autocomplete="current-password" minlength="8" maxlength="32" required>
                <p><button type="submit">Masuk</button></p>
            </form>
        </section>
    <?php } else { ?>
        <section>
            <div class="topline">
                <h2>Perintah yang tersedia</h2>
                <form method="post" action="<?= $escape($runnerUrl) ?>">
                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit">Keluar</button>
                </form>
            </div>
            <div class="grid">
                <?php foreach ([
                    'migrate-status' => ['php artisan migrate:status', 'Periksa migration yang sudah dan belum diterapkan.'],
                    'clear-cache' => ['php artisan optimize:clear', 'Bersihkan cache aplikasi dan framework.'],
                    'clear-config' => ['php artisan config:clear', 'Bersihkan cache konfigurasi tanpa membuka halaman Laravel.'],
                    'migrate' => ['php artisan migrate --force', 'Terapkan perubahan skema database. Pastikan backup tersedia.'],
                ] as $commandKey => [$commandLabel, $description]) { ?>
                    <article>
                        <h3><code><?= $escape($commandLabel) ?></code></h3>
                        <p class="muted"><?= $escape($description) ?></p>
                        <form method="post" action="<?= $escape($runnerUrl) ?>">
                            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                            <input type="hidden" name="action" value="run">
                            <input type="hidden" name="command" value="<?= $escape($commandKey) ?>">
                            <?php if ($commandKey === 'migrate') { ?>
                                <label><input type="checkbox" name="confirm_migrate" value="yes" required> Saya sudah menyiapkan backup dan menyetujui migration.</label>
                                <button class="warning" type="submit">Jalankan migration</button>
                            <?php } else { ?>
                                <button type="submit">Jalankan</button>
                            <?php } ?>
                        </form>
                    </article>
                <?php } ?>
            </div>
        </section>

        <?php if (is_array($result) && isset($result['label'], $result['exit_code'], $result['output'])) { ?>
            <section class="result">
                <h2>Hasil perintah</h2>
                <p><code><?= $escape((string) $result['label']) ?></code></p>
                <p class="status">Exit code: <?= $escape((string) $result['exit_code']) ?></p>
                <pre><?= $escape($result['output'] !== '' ? (string) $result['output'] : 'Perintah selesai tanpa output.') ?></pre>
            </section>
        <?php } ?>
    <?php } ?>
</main>
</body>
</html>
