<?php

namespace App\Filament\User\Pages;

use App\Filament\Concerns\YearFilterable;
use App\Models\NewsPost;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Pages\Page;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class NewsMainPage extends Page implements HasTable
{
    use InteractsWithTable;
    use YearFilterable;

    protected static ?string $title = 'Riwayat Berita';

    protected static ?string $slug = 'kirim-berita';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'Kirim Berita';

    protected static string|UnitEnum|null $navigationGroup = 'Kegiatan';

    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.user.pages.news-main';

    protected function getTableHeader(): View|Htmlable|null
    {
        return $this->getYearFilterHeader();
    }

    protected function getTableQuery(): Builder|Relation
    {
        return $this->applyYearFilter(
            NewsPost::query()
                ->where('author_id', Auth::id())
                ->with('category')
                ->latest('created_at'),
            'created_at',
        );
    }

    protected function getTableColumns(): array
    {
        return [
            ImageColumn::make('thumbnail_path')
                ->label('Foto Sampul')
                ->extraImgAttributes(['loading' => 'lazy', 'decoding' => 'async'])
                ->square(),
            TextColumn::make('title')
                ->label('Judul')
                ->searchable()
                ->sortable()
                ->limit(40),
            TextColumn::make('category.name')
                ->label('Kategori')
                ->badge(),
            TextColumn::make('status')
                ->label('Status')
                ->badge()
                ->colors([
                    'gray' => 'draft',
                    'success' => 'publish',
                ])
                ->formatStateUsing(fn (?string $state): ?string => match ($state) {
                    'draft' => 'Draf',
                    'publish' => 'Terbit',
                    default => $state,
                }),
            TextColumn::make('created_at')
                ->label('Waktu Dikirim')
                ->dateTime('d F Y H:i:s')
                ->sortable(),
            TextColumn::make('viewer_count')
                ->label('Jumlah Pengunjung')
                ->sortable(),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (NewsPost $record): bool => $record->author_id === Auth::id() && $record->status === 'draft'),
        ];
    }

    protected function getTableBulkActions(): array
    {
        return [];
    }
}
