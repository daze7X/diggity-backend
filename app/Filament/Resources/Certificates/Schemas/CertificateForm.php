<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('enrollment_id')
                    ->label('Enrollment (Opsional)')
                    ->relationship('enrollment', 'id')
                    ->searchable()
                    ->preload()
                    ->helperText('Kosongkan jika menerbitkan sertifikat manual (mis. Workshop/Corporate Training).'),

                Select::make('user_id')
                    ->label('Peserta / Pengguna')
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

                TextInput::make('certificate_number')
                    ->label('Nomor Sertifikat')
                    ->default(fn () => 'CERT/DGTY/' . now()->format('Ym') . '/' . strtoupper(Str::random(4)))
                    ->unique(table: 'certificates', ignoreRecord: true)
                    ->required()
                    ->helperText('Terisi otomatis oleh sistem (format resmi Diggity), dapat disesuaikan jika perlu.'),

                TextInput::make('verification_hash')
                    ->label('Verification Hash')
                    ->default(fn () => hash('sha256', (string) Str::uuid() . now()->timestamp))
                    ->unique(table: 'certificates', ignoreRecord: true)
                    ->readOnly()
                    ->required()
                    ->helperText('Kode kriptografi SHA-256 otomatis untuk halaman verifikasi keaslian sertifikat.'),

                DateTimePicker::make('issued_at')
                    ->label('Tanggal Terbit')
                    ->default(fn () => now())
                    ->required(),
            ]);
    }
}
