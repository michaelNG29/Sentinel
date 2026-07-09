<?php

namespace App\Filament\Resources\MissingPeople;

use App\Filament\Resources\MissingPeople\Pages\CreateMissingPerson;
use App\Filament\Resources\MissingPeople\Pages\EditMissingPerson;
use App\Filament\Resources\MissingPeople\Pages\ListMissingPeople;
use App\Filament\Resources\MissingPeople\Schemas\MissingPersonForm;
use App\Filament\Resources\MissingPeople\Tables\MissingPeopleTable;
use App\Models\MissingPerson;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MissingPersonResource extends Resource
{
    protected static ?string $model = MissingPerson::class;

    

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlassCircle;

    public static function form(Schema $schema): Schema
    {
        return MissingPersonForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MissingPeopleTable::configure($table);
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
            'index' => ListMissingPeople::route('/'),
            'create' => CreateMissingPerson::route('/create'),
            'edit' => EditMissingPerson::route('/{record}/edit'),
        ];
    }
}
