<?php

namespace App\Filament\Resources\Careers\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CareerForm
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
                            TextInput::make('title')
                                ->label('Job Title')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug($state ?? ''))),

                            TextInput::make('slug')
                                ->label('URL Slug')
                                ->required()
                                ->maxLength(255)
                                ->unique(table: 'careers', ignoreRecord: true),

                            Grid::make(2)->schema([
                                TextInput::make('department')
                                    ->label('Department')
                                    ->maxLength(255)
                                    ->placeholder('Misal: Technology, Marketing'),

                                Select::make('level')
                                    ->label('Experience Level')
                                    ->options([
                                        'Internship' => 'Internship',
                                        'Junior' => 'Junior',
                                        'Middle' => 'Middle',
                                        'Senior' => 'Senior',
                                        'Lead' => 'Lead',
                                        'Manager' => 'Manager',
                                    ])
                                    ->native(false),

                                Select::make('type')
                                    ->label('Employment Type')
                                    ->options([
                                        'Full-time' => 'Full-time',
                                        'Part-time' => 'Part-time',
                                        'Contract' => 'Contract',
                                        'Internship' => 'Internship',
                                        'Freelance' => 'Freelance / Project-based',
                                    ])
                                    ->required()
                                    ->native(false),

                                Select::make('location')
                                    ->label('Work Arrangement')
                                    ->options([
                                        'On-site' => 'On-site',
                                        'Hybrid' => 'Hybrid',
                                        'Remote' => 'Remote',
                                    ])
                                    ->required()
                                    ->native(false),
                            ]),
                        ])->columnSpan(2),

                    Section::make('Hiring & Compensation')
                        ->schema([
                            Toggle::make('is_active')
                                ->label('Status Aktif')
                                ->default(true),

                            DateTimePicker::make('closing_date')
                                ->label('Closing Date (Deadline)'),
                            
                            TextInput::make('education')
                                ->label('Minimum Education')
                                ->placeholder('D3/S1'),

                            TextInput::make('salary_min')
                                ->label('Salary Min (IDR)')
                                ->numeric()
                                ->prefix('Rp'),

                            TextInput::make('salary_max')
                                ->label('Salary Max (IDR)')
                                ->numeric()
                                ->prefix('Rp'),
                        ])->columnSpan(1),

                    Section::make('Job Details')
                        ->schema([
                            MarkdownEditor::make('description')
                                ->label('Overview')
                                ->required()
                                ->columnSpanFull(),

                            TagsInput::make('responsibilities')
                                ->label('Responsibilities')
                                ->helperText('Ketik dan tekan Enter untuk tiap poin tanggung jawab.')
                                ->columnSpanFull(),

                            TagsInput::make('requirements')
                                ->label('Requirements')
                                ->helperText('Ketik dan tekan Enter untuk tiap poin kualifikasi.')
                                ->columnSpanFull(),
                                
                            TagsInput::make('nice_to_have')
                                ->label('Nice to Have (Optional)')
                                ->helperText('Poin tambahan yang diutamakan.')
                                ->columnSpanFull(),

                            TagsInput::make('benefits')
                                ->label('Benefits (What You\'ll Get)')
                                ->helperText('Contoh: Real Project Experience: Terlibat dalam proyek digital nyata.')
                                ->columnSpanFull(),

                            TagsInput::make('required_skills')
                                ->label('Required Skills (Chips)')
                                ->helperText('Contoh: Laravel, React, SEO, Figma')
                                ->columnSpanFull(),
                        ])->columnSpanFull(),

                    Section::make('SEO & Translations')
                        ->schema([
                            \App\Filament\Resources\Support\SeoForm::make(),
                            \App\Filament\Resources\Support\TranslationForm::make([
                                'title' => 'text',
                                'department' => 'text',
                                'description' => 'markdown',
                            ]),
                        ])
                        ->collapsed()
                        ->columnSpanFull(),
                ])
            ]);
    }
}
