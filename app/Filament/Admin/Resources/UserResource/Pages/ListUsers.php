<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use App\Jobs\GenerateMemberQrCodesJob;
use App\Jobs\RegenerateMemberQrCodesJob;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Pengguna')
                ->size('sm'),
            Action::make('exportPdf')
                ->label('PDF Pengguna')
                ->icon('heroicon-o-document-text')
                ->url(fn (): string => route('reports.user.pdf'))
                ->size('sm')
                ->openUrlInNewTab(),
            Action::make('exportExcel')
                ->label('Excel Pengguna')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn (): string => route('reports.user.excel'))
                ->size('sm')
                ->openUrlInNewTab(),
            Action::make('generateMassQr')
                ->label('Generate Massal QR')
                ->color('success')
                ->size('sm')
                ->requiresConfirmation()
                ->modalHeading('Buat Kode QR untuk akun yang belum memilikinya')
                ->action(static function (): void {
                    GenerateMemberQrCodesJob::dispatchSync();
                })
                ->successNotificationTitle('Kode QR untuk akun tanpa QR berhasil dibuat'),
            Action::make('regenerateMassQr')
                ->label('Buat Ulang QR Massal')
                ->color('danger')
                ->size('sm')
                ->requiresConfirmation()
                ->modalHeading('Buat Ulang Kode QR untuk akun yang sudah memilikinya')
                ->action(static function (): void {
                    RegenerateMemberQrCodesJob::dispatchSync();
                })
                ->successNotificationTitle('Kode QR semua akun berhasil dibuat ulang'),
        ];
    }
}
