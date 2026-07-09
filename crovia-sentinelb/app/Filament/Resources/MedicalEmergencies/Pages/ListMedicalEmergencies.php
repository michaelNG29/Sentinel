<?php

namespace App\Filament\Resources\MedicalEmergencies\Pages;

use App\Filament\Resources\MedicalEmergencies\MedicalEmergencyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMedicalEmergencies extends ListRecords
{
    protected static string $resource = MedicalEmergencyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
