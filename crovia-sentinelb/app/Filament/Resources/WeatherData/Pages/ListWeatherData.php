<?php

namespace App\Filament\Resources\WeatherData\Pages;

use App\Filament\Resources\WeatherData\WeatherDataResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWeatherData extends ListRecords
{
    protected static string $resource = WeatherDataResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
