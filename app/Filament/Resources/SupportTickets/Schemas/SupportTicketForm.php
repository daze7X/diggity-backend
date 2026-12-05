<?php

namespace App\Filament\Resources\SupportTickets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class SupportTicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Pelanggan / Pengguna')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->disabled(fn (string $operation): bool => $operation === 'edit')
                    ->dehydrated()
                    ->required(),

                TextInput::make('ticket_number')
                    ->label('Nomor Tiket')
                    ->default(fn () => 'TKT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)))
                    ->unique(table: 'support_tickets', ignoreRecord: true)
                    ->readOnly()
                    ->required()
                    ->helperText('Nomor tiket otomatis dibuat oleh sistem.'),

                TextInput::make('subject')
                    ->label('Subjek / Keluhan')
                    ->placeholder('Ringkasan kendala atau pertanyaan pelanggan')
                    ->disabled(fn (string $operation): bool => $operation === 'edit')
                    ->dehydrated()
                    ->required()
                    ->maxLength(255),

                Select::make('category')
                    ->label('Kategori Bantuan')
                    ->options([
                        'general' => 'General Inquiry',
                        'billing' => 'Billing & Payment',
                        'technical' => 'Technical Support',
                    ])
                    ->default('general')
                    ->disabled(fn (string $operation): bool => $operation === 'edit')
                    ->dehydrated()
                    ->required()
                    ->native(false),

                Select::make('status')
                    ->label('Status Tiket')
                    ->options([
                        'open' => 'Open (Terbuka)',
                        'in_progress' => 'In Progress (Diproses)',
                        'resolved' => 'Resolved (Selesai)',
                        'closed' => 'Closed (Ditutup)',
                    ])
                    ->default('open')
                    ->required()
                    ->native(false),

                Select::make('priority')
                    ->label('Prioritas')
                    ->options([
                        'low' => 'Low (Rendah)',
                        'medium' => 'Medium (Sedang)',
                        'high' => 'High (Tinggi)',
                    ])
                    ->default('medium')
                    ->required()
                    ->native(false),
            ]);
    }
}
