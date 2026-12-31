<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Symfony\Component\Console\Output\BufferedOutput;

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
$flashMessage = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);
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
                    $_SESSION['flash_message'] = 'PIN benar. Akses Artisan berhasil dibuka.';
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
                'route:list' => [
                    'label' => 'php artisan route:list',
                    'command' => 'route:list',
                    'parameters' => [],
                    'description' => 'Tampilkan daftar route aplikasi.',
                ],
                'migrate:status' => [
                    'label' => 'php artisan migrate:status',
                    'command' => 'migrate:status',
                    'parameters' => [],
                    'description' => 'Periksa status migration pada database.',
                ],
                'optimize:clear' => [
                    'label' => 'php artisan optimize:clear',
                    'command' => 'optimize:clear',
                    'parameters' => [],
                    'description' => 'Bersihkan cache aplikasi dan framework.',
                ],
                'cache:clear' => [
                    'label' => 'php artisan cache:clear',
                    'command' => 'cache:clear',
                    'parameters' => [],
                    'description' => 'Bersihkan cache aplikasi.',
                ],
                'config:clear' => [
                    'label' => 'php artisan config:clear',
                    'command' => 'config:clear',
                    'parameters' => [],
                    'description' => 'Bersihkan cache konfigurasi.',
                ],
                'route:clear' => [
                    'label' => 'php artisan route:clear',
                    'command' => 'route:clear',
                    'parameters' => [],
                    'description' => 'Bersihkan cache route.',
                ],
                'view:clear' => [
                    'label' => 'php artisan view:clear',
                    'command' => 'view:clear',
                    'parameters' => [],
                    'description' => 'Bersihkan cache view.',
                ],
                'migrate --force' => [
                    'label' => 'php artisan migrate --force',
                    'command' => 'migrate',
                    'parameters' => ['--force' => true],
                    'description' => 'Terapkan migration database.',
                    'requires_confirmation' => true,
                ],
            ];

            $submittedCommand = $_POST['command'] ?? '';
            if (! is_string($submittedCommand) || strlen($submittedCommand) > 120) {
                http_response_code(400);
                $pageError = 'Masukkan satu perintah Artisan yang didukung.';
            } else {
                $commandKey = trim($submittedCommand);
                if (preg_match('/\Aphp\s+artisan\s+/i', $commandKey) === 1) {
                    $commandKey = preg_replace('/\Aphp\s+artisan\s+/i', '', $commandKey) ?? '';
                }
                $commandKey = strtolower(trim($commandKey));

                if (! isset($commands[$commandKey])) {
                    http_response_code(400);
                    $pageError = 'Perintah tidak diizinkan. Gunakan salah satu perintah yang didukung.';
                } elseif (($commands[$commandKey]['requires_confirmation'] ?? false) && ($_POST['confirm_migrate'] ?? '') !== 'yes') {
                    http_response_code(400);
                    $pageError = 'Konfirmasi backup diperlukan untuk menjalankan migration.';
                } else {
                    $command = $commands[$commandKey];
                    $autoloadPath = $projectRoot.'/vendor/autoload.php';
                    $bootstrapPath = $projectRoot.'/bootstrap/app.php';
                    $exitCode = 1;
                    $output = '';

                    if (! is_file($autoloadPath) || ! is_file($bootstrapPath)) {
                        $output = 'Composer autoload or the Laravel bootstrap file is missing.';
                    } else {
                        $outputBuffer = null;

                        try {
                            require_once $autoloadPath;
                            $outputBuffer = new BufferedOutput();
                            if (function_exists('set_time_limit')) {
                                set_time_limit(185);
                            }

                            $app = require $bootstrapPath;
                            $kernel = $app->make(Kernel::class);
                            $exitCode = $kernel->call($command['command'], $command['parameters'], $outputBuffer);
                            $output = trim($outputBuffer->fetch());
                        } catch (\Throwable $exception) {
                            $exitCode = 1;
                            $output = $exception::class.': '.$exception->getMessage();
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
    <meta name="theme-color" content="#061b4c">
    <title>Artisan Console - Pramuka USU</title>
    <style>
        :root { color-scheme: dark; font-family: Inter, ui-sans-serif, system-ui, sans-serif; background: #041844; color: #dbeafe; }
        * { box-sizing: border-box; }
        body { position: relative; display: grid; min-height: 100vh; margin: 0; padding: 24px; place-items: center; overflow-x: hidden; background: radial-gradient(ellipse at 15% 15%, rgb(37 99 235 / 20%), transparent 34%), radial-gradient(ellipse at 88% 82%, rgb(37 99 235 / 14%), transparent 35%), #041844; }
        main { position: relative; width: min(100%, 960px); margin: auto; }
        .panel-header, section, article { border: 1px solid #1a3e85; border-radius: 16px; background: #0b255f; }
        .panel-header { display: flex; align-items: center; gap: 16px; margin-bottom: 16px; padding: 22px 26px; }
        .brand { display: grid; width: 52px; height: 52px; flex: 0 0 auto; place-items: center; border-radius: 13px; color: #fff; background: #2563eb; box-shadow: 0 8px 26px rgb(37 99 235 / 25%); font-family: Consolas, monospace; font-size: 19px; font-weight: 800; }
        .panel-header h1 { margin: 0 0 4px; font-size: clamp(1.4rem, 4vw, 1.85rem); font-style: italic; letter-spacing: -.04em; }
        .panel-header p, .muted { margin: 0; color: #9bb4dc; font-size: .92rem; line-height: 1.6; }
        section { padding: 24px; }
        .login-panel { width: min(100%, 420px); margin: 0 auto; padding: 34px; text-align: center; }
        .login-panel .brand { margin: 0 auto 18px; }
        h1, h2, h3, p { margin-top: 0; }
        h2 { margin-bottom: 10px; font-size: 1.2rem; }
        .login-panel p { margin-bottom: 22px; }
        .command-form { margin-top: 20px; }
        .command-form input[type="text"] { width: 100%; padding: 14px; border: 1px solid #20478d; border-radius: 8px; outline: none; color: #fff; background: #061a4b; font: inherit; }
        .command-form input[type="text"]:focus { border-color: #60a5fa; box-shadow: 0 0 0 3px rgb(96 165 250 / 18%); }
        .command-examples { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
        .command-examples code { border: 1px solid #1a3e85; border-radius: 6px; background: #061a4b; padding: 5px 8px; }
        .confirmation { display: flex; align-items: flex-start; gap: 10px; margin-top: 18px; font-weight: 500; }
        .confirmation input { flex: 0 0 auto; margin: 3px 0 0; }
        .command-form button { margin-top: 16px; }
        code, pre { font-family: ui-monospace, monospace; }
        code { overflow-wrap: anywhere; color: #c7d9ff; }
        pre { max-height: 28rem; overflow: auto; white-space: pre-wrap; overflow-wrap: anywhere; border: 1px solid #1a3e85; border-radius: 10px; background: #041235; color: #e2e8f0; padding: 16px; }
        label { display: block; margin: 14px 0 8px; text-align: left; font-size: .88rem; font-weight: 700; }
        input[type="password"] { width: 100%; padding: 14px; border: 1px solid #20478d; border-radius: 8px; outline: none; color: #fff; background: #061a4b; font: inherit; }
        input[type="password"]:focus { border-color: #60a5fa; box-shadow: 0 0 0 3px rgb(96 165 250 / 18%); }
        button { min-height: 42px; border: 0; border-radius: 8px; background: #2563eb; color: #fff; cursor: pointer; font: inherit; font-weight: 750; padding: 10px 16px; transition: background .15s ease, transform .15s ease; }
        button:hover { transform: translateY(-1px); background: #3b82f6; }
        button.warning { background: #b45309; }
        .login-panel button { width: 100%; margin-top: 16px; }
        .topline { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .error, .notice { margin-bottom: 14px; border: 1px solid; border-radius: 10px; padding: 12px 14px; }
        .error { border-color: #7f1d3d; background: #47152b; color: #fecdd3; }
        .notice { border-color: #166534; background: #123b36; color: #bbf7d0; }
        .result { margin-top: 18px; }
        .status { font-weight: 700; }
        @media (max-width: 560px) {
            body { padding: 14px; }
            .panel-header { align-items: flex-start; padding: 18px; }
            .login-panel { padding: 25px 20px; }
            section { padding: 18px; }
        }
    </style>
</head>
<body>
<main>
    <header class="panel-header">
        <span class="brand" aria-hidden="true">&gt;_</span>
        <div>
            <h1>Artisan Console</h1>
            <p>Pramuka Universitas Sumatera Utara</p>
        </div>
    </header>

    <?php if (is_string($flashMessage) && $flashMessage !== '') { ?>
        <section class="notice" role="status"><?= $escape($flashMessage) ?></section>
    <?php } ?>

    <?php if ($pageError !== null) { ?>
        <section class="error" role="alert"><?= $escape($pageError) ?></section>
    <?php } ?>

    <?php if (! $isAuthenticated) { ?>
        <section class="login-panel">
            <span class="brand" aria-hidden="true">&gt;_</span>
            <h2>Akses dengan PIN</h2>
            <p class="muted">Masukkan PIN untuk membuka konsol perintah. Halaman ini berjalan terpisah dari Laravel.</p>
            <form method="post" action="<?= $escape($runnerUrl) ?>">
                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                <input type="hidden" name="action" value="login">
                <label for="pin">PIN</label>
                <input id="pin" name="pin" type="password" inputmode="numeric" autocomplete="current-password" minlength="8" maxlength="32" required>
                <button type="submit">Buka Konsol</button>
            </form>
        </section>
    <?php } else { ?>
        <section class="console-panel">
            <div class="topline">
                <div>
                    <h2>Jalankan Perintah Artisan</h2>
                    <p class="muted">Ketik perintah Artisan yang ingin dijalankan.</p>
                </div>
                <form method="post" action="<?= $escape($runnerUrl) ?>">
                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit">Keluar</button>
                </form>
            </div>
            <form class="command-form" method="post" action="<?= $escape($runnerUrl) ?>">
                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                <input type="hidden" name="action" value="run">
                <label for="command">Perintah Artisan</label>
                <input id="command" name="command" type="text" maxlength="120" autocomplete="off" spellcheck="false" placeholder="php artisan route:list" required>
                <p class="muted">Gunakan salah satu perintah yang didukung. Perintah shell dan opsi tambahan ditolak demi keamanan.</p>
                <div class="command-examples" aria-label="Perintah yang didukung">
                    <?php foreach (['route:list', 'migrate:status', 'optimize:clear', 'cache:clear', 'config:clear', 'route:clear', 'view:clear', 'migrate --force'] as $example) { ?>
                        <code><?= $escape($example) ?></code>
                    <?php } ?>
                </div>
                <label class="confirmation">
                    <input type="checkbox" name="confirm_migrate" value="yes">
                    <span>Saya sudah menyiapkan backup dan menyetujui perubahan database (wajib untuk <code>migrate --force</code>).</span>
                </label>
                <button class="warning" type="submit">Jalankan Perintah</button>
            </form>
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
