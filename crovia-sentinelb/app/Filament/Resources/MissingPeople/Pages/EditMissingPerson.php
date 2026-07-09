<?php

namespace App\Filament\Resources\MissingPeople\Pages;

use App\Filament\Resources\MissingPeople\MissingPersonResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMissingPerson extends EditRecord
{
    protected static string $resource = MissingPersonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
