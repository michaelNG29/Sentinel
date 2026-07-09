<?php

namespace App\Filament\Resources\WeatherData;

use App\Filament\Resources\WeatherData\Pages\CreateWeatherData;
use App\Filament\Resources\WeatherData\Pages\EditWeatherData;
use App\Filament\Resources\WeatherData\Pages\ListWeatherData;
use App\Filament\Resources\WeatherData\Schemas\WeatherDataForm;
use App\Filament\Resources\WeatherData\Tables\WeatherDataTable;
use App\Models\WeatherData;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WeatherDataResource extends Resource
{
    protected static ?string $model = WeatherData::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCloud;

    public static function form(Schema $schema): Schema
    {
        return WeatherDataForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WeatherDataTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWeatherData::route('/'),
            'create' => CreateWeatherData::route('/create'),
            'edit' => EditWeatherData::route('/{record}/edit'),
        ];
    }
}
