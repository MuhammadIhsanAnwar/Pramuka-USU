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
