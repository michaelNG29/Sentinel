<?php

namespace App\Filament\Resources\Incidents\Pages;

use App\Filament\Resources\Incidents\IncidentResource;
use App\Filament\Support\ResolvesLocationFormData;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditIncident extends EditRecord
{
    use ResolvesLocationFormData;

    protected static string $resource = IncidentResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return $this->fillLocationFormData($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->mutateLocationFormData($data, 'incidents', required: true, copyCoordinates: true);
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
