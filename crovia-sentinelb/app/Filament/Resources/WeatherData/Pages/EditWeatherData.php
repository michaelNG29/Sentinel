<?php

namespace App\Filament\Resources\WeatherData\Pages;

use App\Filament\Resources\WeatherData\WeatherDataResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWeatherData extends EditRecord
{
    protected static string $resource = WeatherDataResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
