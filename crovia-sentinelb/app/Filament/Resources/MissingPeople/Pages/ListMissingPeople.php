<?php

namespace App\Filament\Resources\MissingPeople\Pages;

use App\Filament\Resources\MissingPeople\MissingPersonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMissingPeople extends ListRecords
{
    protected static string $resource = MissingPersonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
