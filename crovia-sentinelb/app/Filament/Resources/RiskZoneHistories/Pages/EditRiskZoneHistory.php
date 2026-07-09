<?php

namespace App\Filament\Resources\RiskZoneHistories\Pages;

use App\Filament\Resources\RiskZoneHistories\RiskZoneHistoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRiskZoneHistory extends EditRecord
{
    protected static string $resource = RiskZoneHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
