<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Peserta')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('course_id')
                    ->label('Program / Course')
                    ->relationship('course', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),

                DateTimePicker::make('enrolled_at')
                    ->label('Tanggal Pendaftaran')
                    ->default(fn () => now())
                    ->required(),

                DateTimePicker::make('completed_at')
                    ->label('Tanggal Selesai (Opsional)')
                    ->helperText('Otomatis terisi saat peserta menyelesaikan 100% materi.'),

                Select::make('status')
                    ->label('Status Kepesertaan')
                    ->options([
                        'active' => 'Active (Sedang Belajar)',
                        'completed' => 'Completed (Lulus)',
                        'cancelled' => 'Cancelled (Dibatalkan)',
                    ])
                    ->default('active')
                    ->required()
                    ->native(false),
            ]);
    }
}
