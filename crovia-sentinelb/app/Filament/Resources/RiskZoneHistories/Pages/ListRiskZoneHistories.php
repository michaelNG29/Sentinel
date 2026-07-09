<?php

namespace App\Filament\Resources\RiskZoneHistories\Pages;

use App\Filament\Resources\RiskZoneHistories\RiskZoneHistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRiskZoneHistories extends ListRecords
{
    protected static string $resource = RiskZoneHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
