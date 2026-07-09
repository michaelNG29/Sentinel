<?php

namespace App\Filament\Resources\IncidentUpdates\Pages;

use App\Filament\Resources\IncidentUpdates\IncidentUpdateResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditIncidentUpdate extends EditRecord
{
    protected static string $resource = IncidentUpdateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
