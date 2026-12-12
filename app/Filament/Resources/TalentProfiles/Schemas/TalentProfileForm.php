<?php

namespace App\Filament\Resources\TalentProfiles\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TalentProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Profil Talenta')
                            ->columnSpan(2)
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Nama Lengkap')
                                            ->required()
                                            ->maxLength(255),

                                        TextInput::make('email')
                                            ->label('Email')
                                            ->email()
                                            ->required()
                                            ->maxLength(255),

                                        TextInput::make('phone')
                                            ->label('No. WhatsApp / Telepon')
                                            ->tel()
                                            ->maxLength(50),

                                        TextInput::make('experience_years')
                                            ->label('Pengalaman (Tahun)')
                                            ->numeric()
                                            ->minValue(0)
                                            ->maxValue(60),
                                    ]),

                                TagsInput::make('skills')
                                    ->label('Bidang Minat / Keahlian (Skills)')
                                    ->placeholder('Tambah keahlian lalu tekan Enter...')
                                    ->columnSpanFull(),

                                TagsInput::make('portfolio_links')
                                    ->label('Link Portofolio / LinkedIn / GitHub')
                                    ->placeholder('Tempel URL lalu tekan Enter...')
                                    ->columnSpanFull(),

                                Textarea::make('description')
                                    ->label('Catatan / Ringkasan Pengalaman')
                                    ->rows(4)
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Status & Klasifikasi')
                            ->columnSpan(1)
                            ->schema([
                                Select::make('type')
                                    ->label('Jalur Pendaftaran')
                                    ->options([
                                        'talent_pool'      => 'Talent Pool',
                                        'talent_community' => 'Talent Community',
                                        'mentor'           => 'Mentor & Contributor',
                                        'individual'       => 'Individual',
                                        'dedicated_team'   => 'Dedicated Team',
                                    ])
                                    ->default('talent_pool')
                                    ->required(),

                                Select::make('status')
                                    ->label('Status Review HR')
                                    ->options([
                                        'pending'  => 'Pending',
                                        'reviewed' => 'Reviewed',
                                        'accepted' => 'Accepted',
                                        'rejected' => 'Rejected',
                                    ])
                                    ->default('pending')
                                    ->required(),

                                TextInput::make('resume_path')
                                    ->label('Path Resume / CV (Opsional)')
                                    ->maxLength(255),
                            ]),
                    ]),
            ]);
    }
}
