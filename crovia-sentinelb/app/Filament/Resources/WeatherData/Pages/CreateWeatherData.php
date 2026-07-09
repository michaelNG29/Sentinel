<?php

namespace App\Filament\Resources\WeatherData\Pages;

use App\Filament\Resources\WeatherData\WeatherDataResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWeatherData extends CreateRecord
{
    protected static string $resource = WeatherDataResource::class;
}
