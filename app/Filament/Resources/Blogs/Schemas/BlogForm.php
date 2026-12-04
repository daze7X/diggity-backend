<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TagsInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                    Section::make('Basic Information')
                        ->schema([
                            Select::make('content_type')
                                ->options([
                                    'blog' => 'Blog & Education',
                                    'news' => 'News & Announcement',
                                    'success_story' => 'Success Story',
                                    'community' => 'Community',
                                    'partnership' => 'Partnership',
                                ])
                                ->default('blog')
                                ->required()
                                ->live(),

                            Select::make('category_id')
                                ->relationship('category', 'name', fn ($query) => $query->where('type', 'blog'))
                                ->label('Kategori')
                                ->searchable()
                                ->preload()
                                ->required(),

                            TextInput::make('title')
                                ->required()
                                ->maxLength(255)
                                ->lazy()
                                ->afterStateUpdated(fn ($set, $state) => $set('slug', Str::slug($state))),

                            TextInput::make('slug')
                                ->required()
                                ->maxLength(255)
                                ->unique(table: 'blogs', ignoreRecord: true),
                            
                            Textarea::make('excerpt')
                                ->label('Short Excerpt')
                                ->maxLength(500)
                                ->columnSpanFull(),

                            MarkdownEditor::make('content')
                                ->label('Isi Konten')
                                ->required()
                                ->columnSpanFull(),
                        ])->columnSpan(2),

                    Section::make('Publishing & Metadata')
                        ->schema([
                            Select::make('status')
                                ->options([
                                    'draft' => 'Draft',
                                    'published' => 'Published',
                                    'archived' => 'Archived',
                                ])
                                ->default('draft')
                                ->required(),

                            DateTimePicker::make('published_date')
                                ->label('Published Date'),

                            TextInput::make('author')
                                ->label('Author Name')
                                ->default('Diggity Editorial'),

                            TagsInput::make('tags')
                                ->label('Tags / Keywords'),

                            Toggle::make('is_featured')
                                ->label('Featured Content')
                                ->default(false),
                            
                            TextInput::make('featured_priority')
                                ->label('Featured Priority (1-4)')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(4)
                                ->nullable(),

                            FileUpload::make('image')
                                ->label('Thumbnail / Hero Image')
                                ->image()
                                ->disk(env('FILESYSTEM_DISK', 'public'))
                                ->directory('blogs')
                                ->nullable(),
                        ])->columnSpan(1),
                ]),

                Section::make('SEO & Translations')
                    ->columnSpanFull()
                    ->schema([
                        \App\Filament\Resources\Support\SeoForm::make(),
                        \App\Filament\Resources\Support\TranslationForm::make([
                            'title' => 'text',
                            'excerpt' => 'textarea',
                            'content' => 'markdown',
                        ]),
                    ])
                    ->collapsed()
            ]);
    }
}
