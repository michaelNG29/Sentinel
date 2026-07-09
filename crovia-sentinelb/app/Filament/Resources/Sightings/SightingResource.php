<?php

namespace App\Filament\Resources\Sightings;

use App\Filament\Resources\Sightings\Pages\CreateSighting;
use App\Filament\Resources\Sightings\Pages\EditSighting;
use App\Filament\Resources\Sightings\Pages\ListSightings;
use App\Filament\Resources\Sightings\Schemas\SightingForm;
use App\Filament\Resources\Sightings\Tables\SightingsTable;
use App\Models\Sighting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SightingResource extends Resource
{
    protected static ?string $model = Sighting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEye;

    public static function form(Schema $schema): Schema
    {
        return SightingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SightingsTable::configure($table);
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
            'index' => ListSightings::route('/'),
            'create' => CreateSighting::route('/create'),
            'edit' => EditSighting::route('/{record}/edit'),
        ];
    }
}
