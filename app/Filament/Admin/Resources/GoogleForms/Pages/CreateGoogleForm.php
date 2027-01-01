<?php

namespace App\Filament\Admin\Resources\GoogleForms\Pages;

use App\Filament\Admin\Resources\GoogleForms\GoogleFormResource;
use App\Models\GoogleForm;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;

class CreateGoogleForm extends CreateRecord
{
    protected static string $resource = GoogleFormResource::class;

    protected function afterCreate(): void
    {
        /** @var GoogleForm $form */
        $form = $this->record;

        app(EmailNotificationService::class)->notifyMembers(
            'Formulir',
            $form->name,
            [$form->description ?? 'Formulir baru telah tersedia.'],
            route('forms.show', ['googleForm' => $form->getKey()]),
        );
    }
}
