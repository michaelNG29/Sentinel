<?php

namespace App\Filament\Resources\Sightings\Pages;

use App\Filament\Resources\Sightings\SightingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSighting extends EditRecord
{
    protected static string $resource = SightingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
