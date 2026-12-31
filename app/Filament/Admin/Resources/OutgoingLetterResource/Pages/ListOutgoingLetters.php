<?php

namespace App\Filament\Admin\Resources\OutgoingLetterResource\Pages;

use App\Filament\Admin\Resources\OutgoingLetterResource;
use App\Filament\Concerns\YearFilterable;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class ListOutgoingLetters extends ListRecords
{
    use YearFilterable;

    protected function getTableHeader(): View|Htmlable|null
    {
        return $this->getYearFilterHeader();
    }

    public function table(Table $table): Table
    {
        return parent::table($table)
            ->modifyQueryUsing(fn (Builder $query): Builder => $this->applyYearFilter($query, 'issued_at'));
    }

    protected static string $resource = OutgoingLetterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Surat Keluar'),
        ];
    }
}
