<?php

namespace App\Filament\Admin\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;

class ArtisanRunner extends Page
{
    protected static ?string $navigationLabel = 'Artisan';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-command-line';

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan Sistem';

    protected string $view = 'filament.admin.pages.artisan-runner';

    public ?string $lastCommand = null;

    public string $lastOutput = '';

    public ?int $lastExitCode = null;

    public function checkMigrationStatus(): void
    {
        $this->runArtisanCommand('migrate:status');
    }

    public function clearOptimizedCaches(): void
    {
        $this->runArtisanCommand('optimize:clear');
    }

    public function runMigrations(): void
    {
        $this->runArtisanCommand('migrate', ['--force' => true]);
    }

    private function runArtisanCommand(string $command, array $parameters = []): void
    {
        $this->lastCommand = $command;
        $this->lastExitCode = Artisan::call($command, $parameters);
        $this->lastOutput = Artisan::output();

        if ($this->lastExitCode === 0) {
            Notification::make()
                ->title('Perintah berhasil dijalankan')
                ->body($command)
                ->success()
                ->send();

            return;
        }

        Notification::make()
            ->title('Perintah gagal')
            ->body($command.' (exit code '.$this->lastExitCode.')')
            ->danger()
            ->send();
    }
}
