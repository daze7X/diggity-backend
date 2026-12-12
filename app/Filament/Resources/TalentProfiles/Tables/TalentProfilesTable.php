<?php

namespace App\Filament\Resources\TalentProfiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TalentProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Talenta')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('WhatsApp')
                    ->searchable(),

                TextColumn::make('type')
                    ->label('Jalur')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'talent_pool'      => 'primary',
                        'talent_community' => 'info',
                        'mentor'           => 'warning',
                        'dedicated_team'   => 'success',
                        default            => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'talent_pool'      => 'Talent Pool',
                        'talent_community' => 'Talent Community',
                        'mentor'           => 'Mentor',
                        'individual'       => 'Individual',
                        'dedicated_team'   => 'Dedicated Team',
                        default            => $state ?: '-',
                    })
                    ->sortable(),

                TextColumn::make('skills')
                    ->label('Bidang / Skills')
                    ->badge()
                    ->separator(',')
                    ->limitList(2),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'pending'  => 'warning',
                        'reviewed' => 'info',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        default    => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Tgl Daftar')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Jalur Pendaftaran')
                    ->options([
                        'talent_pool'      => 'Talent Pool',
                        'talent_community' => 'Talent Community',
                        'mentor'           => 'Mentor & Contributor',
                        'individual'       => 'Individual',
                        'dedicated_team'   => 'Dedicated Team',
                    ]),
                SelectFilter::make('status')
                    ->label('Status Review')
                    ->options([
                        'pending'  => 'Pending',
                        'reviewed' => 'Reviewed',
                        'accepted' => 'Accepted',
                        'rejected' => 'Rejected',
                    ]),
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
