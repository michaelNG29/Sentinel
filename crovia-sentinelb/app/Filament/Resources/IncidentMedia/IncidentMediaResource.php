<?php

namespace App\Filament\Resources\IncidentMedia;

use App\Filament\Resources\IncidentMedia\Pages\CreateIncidentMedia;
use App\Filament\Resources\IncidentMedia\Pages\EditIncidentMedia;
use App\Filament\Resources\IncidentMedia\Pages\ListIncidentMedia;
use App\Filament\Resources\IncidentMedia\Schemas\IncidentMediaForm;
use App\Filament\Resources\IncidentMedia\Tables\IncidentMediaTable;
use App\Models\IncidentMedia;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class IncidentMediaResource extends Resource
{
    protected static ?string $model = IncidentMedia::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static string|UnitEnum|null $navigationGroup = 'Operation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    public static function form(Schema $schema): Schema
    {
        return IncidentMediaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IncidentMediaTable::configure($table);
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
            'index' => ListIncidentMedia::route('/'),
            'create' => CreateIncidentMedia::route('/create'),
            'edit' => EditIncidentMedia::route('/{record}/edit'),
        ];
    }
}
