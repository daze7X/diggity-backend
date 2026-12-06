<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['category.parent'])->withCount('pricings'))
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Produk')
                    ->weight('bold')
                    ->description(fn ($record): ?string => $record->sku ? "SKU: {$record->sku}" : null)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('category.parent.name')
                    ->label('Grup Utama')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Business Software'   => 'info',
                        'Digital Marketplace' => 'success',
                        default               => 'gray',
                    })
                    ->placeholder('Umum'),

                TextColumn::make('category.name')
                    ->label('Subkategori')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Harga Dasar')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('billing_period')
                    ->label('Periode')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'monthly'  => 'info',
                        'yearly'   => 'primary',
                        'one_time' => 'success',
                        'custom'   => 'warning',
                        default    => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'one_time' => 'Sekali Bayar',
                        'monthly'  => 'Bulanan',
                        'yearly'   => 'Tahunan',
                        'custom'   => 'Custom',
                        default    => $state ?: '-',
                    })
                    ->sortable(),

                TextColumn::make('pricings_count')
                    ->label('Paket Harga')
                    ->badge()
                    ->color(fn ($state): string => ((int) $state) > 0 ? 'primary' : 'gray')
                    ->formatStateUsing(fn ($state): string => ((int) $state) . ' paket')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                IconColumn::make('is_popular')
                    ->label('Populer')
                    ->boolean(),

                TextColumn::make('version')
                    ->label('Versi')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('parent_group')
                    ->label('Grup Produk')
                    ->options(fn (): array => Category::where('type', 'product')
                        ->whereNull('parent_id')
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->toArray())
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['value'] ?? null)) {
                            return $query;
                        }
                        $parentId = $data['value'];
                        return $query->whereHas('category', fn (Builder $q) => $q
                            ->where('parent_id', $parentId)
                            ->orWhere('id', $parentId));
                    }),

                SelectFilter::make('category_id')
                    ->label('Subkategori')
                    ->relationship('category', 'name', fn (Builder $query) => $query
                        ->where('type', 'product')
                        ->whereNotNull('parent_id')
                        ->orderBy('name'))
                    ->searchable()
                    ->preload(),

                SelectFilter::make('billing_period')
                    ->label('Periode Tagihan')
                    ->options([
                        'one_time' => 'Sekali Bayar (One-Time)',
                        'monthly'  => 'Bulanan (Monthly)',
                        'yearly'   => 'Tahunan (Yearly)',
                        'custom'   => 'Custom / Enterprise',
                    ]),

                SelectFilter::make('status_active')
                    ->label('Status Aktif')
                    ->options([
                        'active'   => 'Aktif (Tampil)',
                        'inactive' => 'Nonaktif (Tersembunyi)',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'active'   => $query->whereRaw('is_active = true'),
                            'inactive' => $query->whereRaw('is_active = false'),
                            default    => $query,
                        };
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
