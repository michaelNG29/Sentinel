<?php

namespace App\Filament\Resources\Responders\Pages;

use App\Filament\Resources\Responders\RespondersResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditResponders extends EditRecord
{
    protected static string $resource = RespondersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
