<?php

namespace App\Filament\Resources\UserLicenses\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class UserLicenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Pengguna')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('product_id')
                    ->label('Produk Digital')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('license_key')
                    ->label('License Key')
                    ->default(fn () => 'DGTY-LIC-' . strtoupper(Str::random(16)))
                    ->unique(table: 'user_licenses', ignoreRecord: true)
                    ->readOnly()
                    ->required()
                    ->helperText('Kunci lisensi otomatis dibuat oleh sistem.'),

                Select::make('status')
                    ->label('Status Lisensi')
                    ->options([
                        'active' => 'Active (Aktif)',
                        'expired' => 'Expired (Kedaluwarsa)',
                        'revoked' => 'Revoked (Dicabut)',
                    ])
                    ->default('active')
                    ->required()
                    ->native(false),

                DateTimePicker::make('activated_at')
                    ->label('Tanggal Aktivasi')
                    ->default(fn () => now()),

                DateTimePicker::make('expires_at')
                    ->label('Masa Berlaku Hingga (Opsional)')
                    ->helperText('Kosongkan untuk lisensi seumur hidup (Lifetime).'),
            ]);
    }
}
