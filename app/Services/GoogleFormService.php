<?php

namespace App\Services;

use App\Models\GoogleForm;

class GoogleFormService
{
    public function deactivateExpiredForms(): int
    {
        return GoogleForm::query()
            ->where('is_active', true)
            ->where('ends_at', '<=', now('Asia/Jakarta'))
            ->update(['is_active' => false]);
    }
}
