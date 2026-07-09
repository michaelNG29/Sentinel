<?php

namespace App\Filament\Resources\RiskZones\Pages;

use App\Filament\Resources\RiskZones\RiskZoneResource;
use App\Filament\Support\ResolvesLocationFormData;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRiskZone extends EditRecord
{
    use ResolvesLocationFormData;

    protected static string $resource = RiskZoneResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return $this->fillLocationFormData($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->mutateLocationFormData($data, 'risk_zones', required: true);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
