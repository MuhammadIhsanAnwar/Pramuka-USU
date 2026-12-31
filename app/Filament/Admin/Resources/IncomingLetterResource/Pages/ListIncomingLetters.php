<?php

namespace App\Filament\Admin\Resources\IncomingLetterResource\Pages;

use App\Filament\Admin\Resources\IncomingLetterResource;
use App\Filament\Concerns\YearFilterable;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class ListIncomingLetters extends ListRecords
{
    use YearFilterable;

    protected function getTableHeader(): View|Htmlable|null
    {
        return $this->getYearFilterHeader();
    }

    public function table(Table $table): Table
    {
        return parent::table($table)
            ->modifyQueryUsing(function (Builder $query): Builder {
                $this->applyYearFilter($query, 'letter_date');

                return $query;
            });
    }

    protected static string $resource = IncomingLetterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
