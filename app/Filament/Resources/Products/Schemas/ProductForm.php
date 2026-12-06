<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Informasi Utama Produk')
                            ->description('Tentukan kategori grup, nama produk, dan deskripsi yang tampil di katalog website.')
                            ->columnSpan(2)
                            ->schema([
                                Select::make('category_id')
                                    ->label('Kategori Produk')
                                    ->options(function (): array {
                                        $categories = Category::with('parent')
                                            ->where('type', 'product')
                                            ->orderByRaw('parent_id IS NULL ASC')
                                            ->orderBy('parent_id')
                                            ->orderBy('name')
                                            ->get();

                                        $grouped = [];
                                        foreach ($categories as $cat) {
                                            if ($cat->parent) {
                                                $grouped[$cat->parent->name][$cat->id] = "{$cat->parent->name} › {$cat->name}";
                                            } else {
                                                $grouped['Kategori Induk (Umum)'][$cat->id] = $cat->name;
                                            }
                                        }

                                        return $grouped;
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText('Pilih subkategori di bawah Business Software atau Digital Marketplace agar produk masuk ke etalase yang tepat.'),

                                TextInput::make('name')
                                    ->label('Nama Produk')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Contoh: Diggity HRIS Pro')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($set, $get, ?string $state): void {
                                        if (blank($state)) {
                                            return;
                                        }
                                        if (blank($get('slug'))) {
                                            $set('slug', Str::slug($state));
                                        }
                                        if (blank($get('sku'))) {
                                            $code = strtoupper(Str::substr(preg_replace('/[^A-Za-z0-9]/', '', $state), 0, 8));
                                            $set('sku', 'DIG-' . $code);
                                        }
                                    }),

                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('slug')
                                            ->label('URL Slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(table: 'products', ignoreRecord: true)
                                            ->helperText('Otomatis dibuat dari Nama Produk.'),

                                        TextInput::make('sku')
                                            ->label('Kode SKU')
                                            ->maxLength(100)
                                            ->placeholder('Contoh: DIG-HRIS-01'),
                                    ]),

                                Textarea::make('description')
                                    ->label('Deskripsi Singkat Produk')
                                    ->rows(4)
                                    ->placeholder('Jelaskan fungsi utama dan keunggulan produk ini untuk calon pelanggan...')
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Harga, Lisensi & Status')
                            ->description('Harga dasar katalog & visibilitas.')
                            ->columnSpan(1)
                            ->schema([
                                TextInput::make('price')
                                    ->label('Harga Dasar (Mulai Dari)')
                                    ->required()
                                    ->numeric()
                                    ->default(0)
                                    ->prefix('Rp')
                                    ->helperText('Untuk paket harga bertingkat (Starter/Pro/Enterprise), atur pada tabel "Paket Harga" di bagian bawah halaman Edit.'),

                                Select::make('billing_period')
                                    ->label('Periode Tagihan')
                                    ->options([
                                        'one_time' => 'Sekali Bayar (One-Time)',
                                        'monthly'  => 'Bulanan (Monthly)',
                                        'yearly'   => 'Tahunan (Yearly)',
                                        'custom'   => 'Custom / Enterprise',
                                    ])
                                    ->default('one_time')
                                    ->required(),

                                TextInput::make('version')
                                    ->label('Versi Produk')
                                    ->default('1.0.0')
                                    ->placeholder('1.0.0'),

                                Toggle::make('is_active')
                                    ->label('Aktif (Tampil di Website)')
                                    ->default(true),

                                Toggle::make('is_popular')
                                    ->label('Produk Populer / Unggulan')
                                    ->default(false),

                                FileUpload::make('file_path')
                                    ->label('File Unduhan (.zip / .pdf)')
                                    ->disk('local')
                                    ->directory('product_files')
                                    ->helperText('Opsional — khusus aset digital / template siap unduh.'),
                            ]),
                    ]),

                Section::make('Media & Detail Konten')
                    ->description('Galeri pratinjau, fitur utama, manfaat, target pengguna, dan ketentuan lisensi.')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        FileUpload::make('gallery')
                            ->label('Preview Screenshots (Galeri)')
                            ->disk(env('FILESYSTEM_DISK', 'public'))
                            ->directory('products')
                            ->multiple()
                            ->image()
                            ->reorderable()
                            ->columnSpanFull(),

                        Grid::make(2)
                            ->schema([
                                TagsInput::make('features')
                                    ->label('Fitur Utama (Key Features)')
                                    ->placeholder('Ketik fitur lalu tekan Enter...'),

                                TagsInput::make('benefits')
                                    ->label('Manfaat (Benefits)')
                                    ->placeholder('Ketik manfaat lalu tekan Enter...'),

                                TagsInput::make('use_cases')
                                    ->label('Cocok Untuk (Use Cases)')
                                    ->placeholder('Ketik use case lalu tekan Enter...'),

                                TagsInput::make('integrations')
                                    ->label('Integrasi Sistem')
                                    ->placeholder('Contoh: WhatsApp, Midtrans, Slack...'),
                            ]),

                        Textarea::make('license_info')
                            ->label('Informasi Lisensi')
                            ->rows(3)
                            ->placeholder('Jelaskan syarat lisensi, garansi update, atau dukungan teknis...')
                            ->columnSpanFull(),
                    ]),

                Section::make('Spesifikasi Teknis & FAQ')
                    ->description('Opsional — informasi spesifikasi teknis dan tanya jawab umum produk.')
                    ->columnSpanFull()
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        KeyValue::make('specifications')
                            ->label('Spesifikasi Teknis')
                            ->keyLabel('Spesifikasi')
                            ->valueLabel('Nilai')
                            ->columnSpanFull(),

                        Repeater::make('faq')
                            ->label('Pertanyaan Umum (FAQ)')
                            ->schema([
                                TextInput::make('question')
                                    ->label('Pertanyaan')
                                    ->required(),
                                Textarea::make('answer')
                                    ->label('Jawaban')
                                    ->rows(2)
                                    ->required()
                                    ->columnSpanFull(),
                            ])
                            ->addActionLabel('Tambah FAQ')
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ]),

                Section::make('SEO & Terjemahan Bahasa Inggris')
                    ->description('Pengaturan meta SEO dan versi bahasa Inggris (opsional).')
                    ->columnSpanFull()
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        \App\Filament\Resources\Support\SeoForm::make(),
                        \App\Filament\Resources\Support\TranslationForm::make([
                            'name' => 'text',
                            'description' => 'textarea',
                            'license_info' => 'textarea',
                            'features' => 'tags',
                            'benefits' => 'tags',
                            'use_cases' => 'tags',
                            'integrations' => 'tags',
                        ]),

                        KeyValue::make('en_specifications')
                            ->label('Specifications (English)')
                            ->keyLabel('Specification')
                            ->valueLabel('Value')
                            ->columnSpanFull(),

                        Repeater::make('en_faq')
                            ->label('FAQ (English)')
                            ->schema([
                                TextInput::make('question')
                                    ->label('Question')
                                    ->required(),
                                Textarea::make('answer')
                                    ->label('Answer')
                                    ->rows(2)
                                    ->required()
                                    ->columnSpanFull(),
                            ])
                            ->addActionLabel('Add English FAQ')
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
