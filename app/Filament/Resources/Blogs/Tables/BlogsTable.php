<?php

namespace App\Filament\Resources\Blogs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BlogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Thumbnail')
                    ->height(50)
                    ->width(80),

                TextColumn::make('title')
                    ->label('Judul Konten')
                    ->weight('bold')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('content_type')
                    ->label('Tipe Konten')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'blog' => 'info',
                        'news' => 'success',
                        'success_story' => 'warning',
                        'community' => 'gray',
                        'partnership' => 'primary',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('secondary')
                    ->sortable()
                    ->searchable(),
                    
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        'archived' => 'danger',
                        default => 'gray',
                    }),

                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),

                TextColumn::make('published_date')
                    ->label('Tgl Publish')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('content_type')
                    ->label('Tipe Konten')
                    ->options([
                        'blog' => 'Blog & Education',
                        'news' => 'News & Announcement',
                        'success_story' => 'Success Story',
                        'community' => 'Community',
                        'partnership' => 'Partnership',
                    ]),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'published' => 'Published',
                        'draft' => 'Draft',
                        'archived' => 'Archived',
                    ]),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
