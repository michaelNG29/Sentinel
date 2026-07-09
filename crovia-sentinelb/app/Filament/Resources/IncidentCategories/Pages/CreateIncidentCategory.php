<?php

namespace App\Filament\Resources\IncidentCategories\Pages;

use App\Filament\Resources\IncidentCategories\IncidentCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateIncidentCategory extends CreateRecord
{
    protected static string $resource = IncidentCategoryResource::class;
}
