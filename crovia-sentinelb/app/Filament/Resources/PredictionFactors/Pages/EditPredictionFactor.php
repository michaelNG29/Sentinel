<?php

namespace App\Filament\Resources\PredictionFactors\Pages;

use App\Filament\Resources\PredictionFactors\PredictionFactorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPredictionFactor extends EditRecord
{
    protected static string $resource = PredictionFactorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
