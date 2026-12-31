<?php

namespace App\Console\Commands;

use App\Services\GoogleFormService;
use Illuminate\Console\Command;

class DeactivateExpiredGoogleForms extends Command
{
    protected $signature = 'forms:deactivate-expired';

    protected $description = 'Nonaktifkan Forms yang sudah melewati waktu berakhir.';

    public function handle(GoogleFormService $service): int
    {
        $count = $service->deactivateExpiredForms();

        $this->info("{$count} formulir kedaluwarsa dinonaktifkan.");

        return self::SUCCESS;
    }
}
