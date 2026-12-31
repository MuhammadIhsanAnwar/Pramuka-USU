<?php

namespace App\Console\Commands;

use App\Services\HeregistrationService;
use Illuminate\Console\Command;

class DeactivateOverdueHeregistrationUsers extends Command
{
    protected $signature = 'heregistration:deactivate-overdue';

    protected $description = 'Nonaktifkan Peserta Didik yang belum menyelesaikan heregistrasi melewati tenggat.';

    public function handle(HeregistrationService $service): int
    {
        $count = $service->deactivateOverdueUsers();

        $this->info("{$count} akun dinonaktifkan.");

        return self::SUCCESS;
    }
}
