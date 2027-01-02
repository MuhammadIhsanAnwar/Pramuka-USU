<?php

namespace App\Filament\Admin\Resources\MabigusMemberResource\Pages;

use App\Filament\Admin\Resources\MabigusMemberResource;
use App\Models\MabigusMember;
use App\Services\MemberQrCodeService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMabigusMembers extends ListRecords
{
    protected static string $resource = MabigusMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Anggota Mabigus dan LPK'),
            Action::make('regenerateMassQr')
                ->label('Buat Ulang QR Massal')
                ->icon('heroicon-o-arrow-path')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Buat Ulang Kode QR semua anggota Mabigus dan LPK')
                ->modalDescription('QR lama akan diganti untuk semua anggota yang sudah memiliki QR.')
                ->action(static function (): void {
                    $qrCodeService = app(MemberQrCodeService::class);

                    MabigusMember::query()
                        ->whereNotNull('qr_code_path')
                        ->where('qr_code_path', '!=', '')
                        ->chunk(100, static function ($members) use ($qrCodeService): void {
                            foreach ($members as $member) {
                                $qrCodeService->regenerateFor($member);
                            }
                        });
                })
                ->successNotificationTitle('Kode QR anggota Mabigus dan LPK berhasil dibuat ulang'),
        ];
    }
}
