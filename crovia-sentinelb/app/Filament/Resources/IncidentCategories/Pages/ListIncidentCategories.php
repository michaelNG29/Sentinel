<?php

namespace App\Filament\Resources\IncidentCategories\Pages;

use App\Filament\Resources\IncidentCategories\IncidentCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIncidentCategories extends ListRecords
{
    protected static string $resource = IncidentCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
