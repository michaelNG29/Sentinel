<?php

namespace App\Filament\Resources\MedicalEmergencies\Pages;

use App\Filament\Resources\MedicalEmergencies\MedicalEmergencyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMedicalEmergency extends EditRecord
{
    protected static string $resource = MedicalEmergencyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
