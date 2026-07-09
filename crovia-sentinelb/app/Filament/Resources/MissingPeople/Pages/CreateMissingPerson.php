<?php

namespace App\Filament\Resources\MissingPeople\Pages;

use App\Filament\Resources\MissingPeople\MissingPersonResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMissingPerson extends CreateRecord
{
    protected static string $resource = MissingPersonResource::class;
}
