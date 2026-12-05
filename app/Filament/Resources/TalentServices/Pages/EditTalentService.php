<?php

namespace App\Filament\Resources\TalentServices\Pages;

use App\Filament\Resources\TalentServices\TalentServiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTalentService extends EditRecord
{
    protected static string $resource = TalentServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
