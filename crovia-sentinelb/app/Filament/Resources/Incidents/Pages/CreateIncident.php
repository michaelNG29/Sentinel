<?php

namespace App\Filament\Resources\Incidents\Pages;

use App\Filament\Resources\Incidents\IncidentResource;
use App\Filament\Support\ResolvesLocationFormData;
use Filament\Resources\Pages\CreateRecord;

class CreateIncident extends CreateRecord
{
    use ResolvesLocationFormData;

    protected static string $resource = IncidentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->mutateLocationFormData($data, 'incidents', required: true, copyCoordinates: true);
    }

    protected function afterCreated():void{
        broadcast(new \App\Events\IncidentCreated($this->record));
    }
}
