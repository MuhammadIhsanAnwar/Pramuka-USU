<?php

namespace Tests\Feature;

use Symfony\Component\Process\Process;
use Tests\TestCase;

class ArtisanRunnerTest extends TestCase
{
    public function test_standalone_runner_shows_pin_prompt_without_booting_laravel(): void
    {
        $process = new Process(
            [PHP_BINARY, base_path('public/artisan-runner.php')],
            base_path(),
            ['ARTISAN_RUNNER_PIN' => '12345678'],
        );

        $process->run();

        $this->assertSame(0, $process->getExitCode(), $process->getErrorOutput());
        $this->assertStringContainsString('<title>Artisan Console - Pramuka USU</title>', $process->getOutput());
        $this->assertStringContainsString('Akses dengan PIN', $process->getOutput());
        $this->assertStringNotContainsString('SQLSTATE', $process->getOutput());
    }

    public function test_artisan_directory_entrypoint_shows_the_standalone_pin_page(): void
    {
        $process = new Process(
            [PHP_BINARY, base_path('public/artisan/index.php')],
            base_path(),
            ['ARTISAN_RUNNER_PIN' => '12345678'],
        );

        $process->run();

        $this->assertSame(0, $process->getExitCode(), $process->getErrorOutput());
        $this->assertStringContainsString('<title>Artisan Console - Pramuka USU</title>', $process->getOutput());
        $this->assertStringContainsString('Akses dengan PIN', $process->getOutput());
        $this->assertStringContainsString('action="/artisan/index.php"', $process->getOutput());
    }

    public function test_runner_executes_a_custom_artisan_command_with_arguments(): void
    {
        $sessionName = 'artisan_runner_session';
        $sessionId = bin2hex(random_bytes(20));
        $csrfToken = bin2hex(random_bytes(32));
        $originalSessionName = session_name();
        $originalSessionId = session_id();

        session_name($sessionName);
        session_id($sessionId);
        $this->assertTrue(session_start());
        $_SESSION = [
            'authenticated_at' => time(),
            'csrf_token' => $csrfToken,
        ];
        session_write_close();

        session_name($originalSessionName);
        session_id($originalSessionId);

        $requestScript = sprintf(
            '$_SERVER["REQUEST_METHOD"] = "POST"; $_SERVER["SCRIPT_NAME"] = "/artisan-runner.php"; $_SERVER["REMOTE_ADDR"] = "127.0.0.1"; $_COOKIE["artisan_runner_session"] = %s; $_POST = %s; require %s;',
            var_export($sessionId, true),
            var_export([
                'csrf_token' => $csrfToken,
                'action' => 'run',
                'command' => 'php artisan about --only="environment"',
            ], true),
            var_export(base_path('public/artisan-runner.php'), true),
        );
        $process = new Process(
            [PHP_BINARY, '-r', $requestScript],
            base_path(),
            ['ARTISAN_RUNNER_PIN' => '12345678'],
        );
        $process->setTimeout(180);
        $process->run();

        $this->assertSame(0, $process->getExitCode(), $process->getErrorOutput().$process->getOutput());

        session_name($sessionName);
        session_id($sessionId);
        $this->assertTrue(session_start());
        $result = $_SESSION['command_result'] ?? null;
        $_SESSION = [];
        session_destroy();
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        session_name($originalSessionName);
        session_id($originalSessionId);

        $this->assertIsArray($result);
        $this->assertSame('php artisan about --only="environment"', $result['label']);
        $this->assertSame(0, $result['exit_code']);
        $this->assertStringContainsString('Environment', $result['output']);
    }

    public function test_artisan_url_rewrites_to_the_standalone_runner_without_redirecting_post_requests(): void
    {
        $htaccess = file_get_contents(base_path('public/.htaccess'));

        $this->assertIsString($htaccess);
        $this->assertMatchesRegularExpression(
            '/RewriteRule\s+\^artisan\/\?\$\s+artisan\/index\.php\s+\[L\]/',
            $htaccess,
        );
        $this->assertDoesNotMatchRegularExpression(
            '/RewriteRule\s+\^artisan\$\s+\/artisan\/\s+\[R=302,L\]/',
            $htaccess,
        );
    }
}
