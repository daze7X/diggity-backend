<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dasar Layanan')
                    ->description('Data utama layanan yang akan tampil di menu Solutions dan halaman detail layanan.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->components([
                        Select::make('category_id')
                            ->relationship('category', 'name', fn ($query) => $query->where('type', 'service'))
                            ->label('Kategori Layanan')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),

                        TextInput::make('name')
                            ->label('Nama Layanan')
                            ->placeholder('Contoh: Website Development')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug($state ?? ''))),

                        TextInput::make('slug')
                            ->label('URL Slug')
                            ->placeholder('otomatis-dari-nama-layanan')
                            ->required()
                            ->maxLength(255)
                            ->unique(table: 'services', ignoreRecord: true)
                            ->helperText('Terisi otomatis dari Nama Layanan untuk alamat URL halaman.'),

                        TextInput::make('icon')
                            ->label('Nama Ikon (Opsional)')
                            ->placeholder('Contoh: code, cpu, cloud, palette, megaphone')
                            ->datalist(['code', 'cpu', 'globe', 'cloud', 'shield', 'palette', 'megaphone', 'briefcase', 'database', 'smartphone', 'layers', 'zap'])
                            ->maxLength(255)
                            ->nullable()
                            ->helperText('Boleh dikosongkan — website otomatis memilih ikon berdasarkan nama layanan.'),

                        Textarea::make('description')
                            ->label('Deskripsi Layanan')
                            ->placeholder('Jelaskan ringkasan layanan, masalah yang diselesaikan, dan manfaat bagi klien...')
                            ->rows(4)
                            ->columnSpanFull()
                            ->nullable(),
                    ]),

                Section::make('Cakupan & Paket Layanan')
                    ->description('Daftar ruang lingkup layanan serta paket estimasi harga yang ditampilkan di halaman detail.')
                    ->columnSpanFull()
                    ->collapsible()
                    ->components([
                        TagsInput::make('sub_services')
                            ->label('Cakupan Layanan / Fitur Utama')
                            ->placeholder('Ketik lalu tekan Enter untuk menambah cakupan...')
                            ->helperText('Contoh: Custom UI/UX Design, REST API Integration, SEO Optimization')
                            ->columnSpanFull(),

                        Repeater::make('plans')
                            ->label('Paket Estimasi Harga & Investasi (Opsional)')
                            ->addActionLabel('Tambah Paket Harga')
                            ->defaultItems(0)
                            ->collapsible()
                            ->cloneable()
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Paket')
                                    ->placeholder('Contoh: Starter / Business / Enterprise')
                                    ->required(),
                                TextInput::make('price')
                                    ->label('Estimasi Investasi / Harga')
                                    ->placeholder('Contoh: Mulai Rp 5.000.000')
                                    ->required(),
                                Toggle::make('isPopular')
                                    ->label('Tandai Populer / Rekomendasi')
                                    ->inline(false)
                                    ->default(false),
                                Textarea::make('description')
                                    ->label('Deskripsi Singkat Paket')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                TagsInput::make('features')
                                    ->label('Fitur yang Didapat')
                                    ->placeholder('Ketik fitur lalu tekan Enter...')
                                    ->columnSpanFull()
                                    ->required(),
                            ])
                            ->columns(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Statistik & Teknologi (Opsional)')
                    ->description('Angka pencapaian dan daftar tools/teknologi yang relevan untuk ditampilkan di halaman layanan.')
                    ->columnSpanFull()
                    ->collapsible()
                    ->collapsed()
                    ->components([
                        Repeater::make('stats')
                            ->label('Statistik Layanan')
                            ->addActionLabel('Tambah Statistik')
                            ->helperText('Contoh: Label = "Proyek Selesai", Nilai = "200+" (maksimal 4 item)')
                            ->schema([
                                TextInput::make('label')
                                    ->label('Label Statistik')
                                    ->placeholder('Contoh: Proyek Selesai')
                                    ->required(),
                                TextInput::make('value')
                                    ->label('Nilai Statistik')
                                    ->placeholder('Contoh: 200+')
                                    ->required(),
                            ])
                            ->columns(2)
                            ->maxItems(4)
                            ->defaultItems(0)
                            ->columnSpanFull(),

                        TagsInput::make('tech_stack')
                            ->label('Teknologi / Tools yang Digunakan')
                            ->placeholder('Ketik teknologi lalu tekan Enter (misal: Next.js, Laravel)...')
                            ->columnSpanFull(),
                    ]),

                \App\Filament\Resources\Support\SeoForm::make(),
                \App\Filament\Resources\Support\TranslationForm::make([
                    'name' => 'text',
                    'description' => 'textarea',
                ]),
            ]);
    }
}
