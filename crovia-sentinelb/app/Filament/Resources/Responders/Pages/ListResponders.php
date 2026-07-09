<?php

namespace App\Filament\Resources\Responders\Pages;

use App\Filament\Resources\Responders\ResponderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListResponders extends ListRecords
{
    protected static string $resource = ResponderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
