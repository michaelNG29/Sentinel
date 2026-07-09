<?php

namespace App\Filament\Resources\RiskZones\Pages;

use App\Filament\Resources\RiskZones\RiskZoneResource;
use App\Filament\Support\ResolvesLocationFormData;
use Filament\Resources\Pages\CreateRecord;

class CreateRiskZone extends CreateRecord
{
    use ResolvesLocationFormData;

    protected static string $resource = RiskZoneResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->mutateLocationFormData($data, 'risk_zones', required: true);
    }
}
