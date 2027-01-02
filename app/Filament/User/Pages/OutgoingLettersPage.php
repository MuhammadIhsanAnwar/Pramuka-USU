<?php

namespace App\Filament\User\Pages;

use App\Filament\Concerns\YearFilterable;
use App\Models\OutgoingLetter;
use App\Models\User;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use UnitEnum;

class OutgoingLettersPage extends Page implements HasTable
{
    use InteractsWithTable;
    use YearFilterable;

    protected function getTableHeader(): View|Htmlable|null
    {
        return $this->getYearFilterHeader();
    }

    protected function getTableQuery(): Builder|Relation
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        return $this->applyYearFilter(
            OutgoingLetter::query()
                ->accessibleBy($user)
                ->orderByDesc('issued_at')
                ->orderByDesc('id'),
            'issued_at',
        );
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->label('No.')
                ->sortable(),
            TextColumn::make('issued_at')
                ->label('Tanggal Dikeluarkan')
                ->date('d/m/Y')
                ->sortable(),
            TextColumn::make('letter_type')
                ->label('Jenis Surat')
                ->formatStateUsing(fn (string $state): string => OutgoingLetter::TYPES[$state] ?? $state)
                ->badge()
                ->sortable(),
            TextColumn::make('number')
                ->label('Nomor')
                ->searchable(),
            TextColumn::make('classification')
                ->label('Klasifikasi'),
            TextColumn::make('attachment')
                ->label('Lampiran'),
            TextColumn::make('subject')
                ->label('Perihal/Tentang')
                ->state(fn (OutgoingLetter $record): ?string => $record->letter_type === 'surat_keputusan'
                    ? $record->about
                    : $record->subject)
                ->wrap(),
            TextColumn::make('destination')
                ->label('Tujuan'),
            TextColumn::make('notes')
                ->label('Keterangan')
                ->wrap(),
            TextColumn::make('file_path')
                ->label('Berkas Surat')
                ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Unduh Berkas' : 'Tidak ada berkas')
                ->url(fn (OutgoingLetter $record): ?string => filled($record->file_path)
                    ? route('surat-keluar.file', $record)
                    : null)
                ->openUrlInNewTab(),
        ];
    }

    protected function getTableActions(): array
    {
        return [];
    }

    protected function getTableBulkActions(): array
    {
        return [];
    }

    protected static ?string $title = 'Surat Keluar';

    protected static ?string $slug = 'surat-keluar';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';

    protected static ?string $navigationLabel = 'Surat Keluar';

    protected static string|UnitEnum|null $navigationGroup = 'Surat';

    protected string $view = 'filament.user.pages.outgoing-letters';
}
