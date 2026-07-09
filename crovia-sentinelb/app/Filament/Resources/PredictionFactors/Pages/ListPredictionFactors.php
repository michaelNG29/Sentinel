<?php

namespace App\Filament\Resources\PredictionFactors\Pages;

use App\Filament\Resources\PredictionFactors\PredictionFactorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPredictionFactors extends ListRecords
{
    protected static string $resource = PredictionFactorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
