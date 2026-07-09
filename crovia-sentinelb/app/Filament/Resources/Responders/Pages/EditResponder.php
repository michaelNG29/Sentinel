<?php

namespace App\Filament\Resources\Responders\Pages;

use App\Filament\Resources\Responders\ResponderResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditResponder extends EditRecord
{
    protected static string $resource = ResponderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
