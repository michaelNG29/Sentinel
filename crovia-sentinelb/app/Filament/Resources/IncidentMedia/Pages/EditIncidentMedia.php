<?php

namespace App\Filament\Resources\IncidentMedia\Pages;

use App\Filament\Resources\IncidentMedia\IncidentMediaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditIncidentMedia extends EditRecord
{
    protected static string $resource = IncidentMediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
