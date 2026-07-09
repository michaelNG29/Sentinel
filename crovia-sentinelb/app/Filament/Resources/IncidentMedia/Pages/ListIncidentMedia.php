<?php

namespace App\Filament\Resources\IncidentMedia\Pages;

use App\Filament\Resources\IncidentMedia\IncidentMediaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIncidentMedia extends ListRecords
{
    protected static string $resource = IncidentMediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
