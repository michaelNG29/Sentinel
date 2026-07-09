<?php

namespace App\Filament\Resources\Agencies\Pages;

use App\Filament\Resources\Agencies\AgencyResource;
use App\Filament\Support\ResolvesLocationFormData;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAgency extends EditRecord
{
    use ResolvesLocationFormData;

    protected static string $resource = AgencyResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return $this->fillLocationFormData($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->mutateLocationFormData($data, 'agencies', required: true, copyCoordinates: true);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
