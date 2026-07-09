<?php

namespace App\Filament\Resources\Agencies\Pages;

use App\Filament\Resources\Agencies\AgencyResource;
use App\Filament\Support\ResolvesLocationFormData;
use Filament\Resources\Pages\CreateRecord;

class CreateAgency extends CreateRecord
{
    use ResolvesLocationFormData;

    protected static string $resource = AgencyResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->mutateLocationFormData($data, 'agencies', required: true, copyCoordinates: true);
    }
}
