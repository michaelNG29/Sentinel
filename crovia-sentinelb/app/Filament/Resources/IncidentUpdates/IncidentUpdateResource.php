<?php

namespace App\Filament\Resources\IncidentUpdates;

use App\Filament\Resources\IncidentUpdates\Pages\CreateIncidentUpdate;
use App\Filament\Resources\IncidentUpdates\Pages\EditIncidentUpdate;
use App\Filament\Resources\IncidentUpdates\Pages\ListIncidentUpdates;
use App\Filament\Resources\IncidentUpdates\Schemas\IncidentUpdateForm;
use App\Filament\Resources\IncidentUpdates\Tables\IncidentUpdatesTable;
use App\Models\IncidentUpdate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class IncidentUpdateResource extends Resource
{
    protected static ?string $model = IncidentUpdate::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static string|UnitEnum|null $navigationGroup = 'Operation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    public static function form(Schema $schema): Schema
    {
        return IncidentUpdateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IncidentUpdatesTable::configure($table);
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
            'index' => ListIncidentUpdates::route('/'),
            'create' => CreateIncidentUpdate::route('/create'),
            'edit' => EditIncidentUpdate::route('/{record}/edit'),
        ];
    }
}
