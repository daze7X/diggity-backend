<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Pelanggan')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('order_number')
                    ->label('Nomor Pesanan')
                    ->default(fn () => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)))
                    ->unique(table: 'orders', ignoreRecord: true)
                    ->readOnly()
                    ->required()
                    ->helperText('Nomor pesanan otomatis dibuat oleh sistem.'),

                TextInput::make('total_amount')
                    ->label('Total Nominal')
                    ->prefix('Rp')
                    ->required()
                    ->numeric()
                    ->default(0),

                Select::make('status')
                    ->label('Status Pesanan')
                    ->options([
                        'pending' => 'Pending (Menunggu)',
                        'processing' => 'Processing (Diproses)',
                        'completed' => 'Completed (Selesai)',
                        'cancelled' => 'Cancelled (Dibatalkan)',
                    ])
                    ->default('pending')
                    ->required()
                    ->native(false),

                Select::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'midtrans' => 'Midtrans Payment Gateway',
                        'bank_transfer' => 'Transfer Bank Manual',
                        'qris' => 'QRIS',
                        'free' => 'Gratis / Promo',
                    ])
                    ->default('midtrans')
                    ->native(false),

                Select::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options([
                        'unpaid' => 'Unpaid (Belum Dibayar)',
                        'paid' => 'Paid (Lunas)',
                        'failed' => 'Failed (Gagal)',
                        'refunded' => 'Refunded (Dikembalikan)',
                    ])
                    ->default('unpaid')
                    ->required()
                    ->native(false),
            ]);
    }
}
