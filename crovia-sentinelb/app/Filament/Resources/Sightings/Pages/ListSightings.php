<?php

namespace App\Filament\Resources\Sightings\Pages;

use App\Filament\Resources\Sightings\SightingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSightings extends ListRecords
{
    protected static string $resource = SightingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
