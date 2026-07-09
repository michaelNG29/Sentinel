<?php

namespace App\Filament\Resources\Responders;

use App\Filament\Resources\Responders\Pages\CreateResponder;
use App\Filament\Resources\Responders\Pages\EditResponder;
use App\Filament\Resources\Responders\Pages\ListResponders;
use App\Filament\Resources\Responders\Schemas\ResponderForm;
use App\Filament\Resources\Responders\Tables\RespondersTable;
use App\Models\Responder;
use UnitEnum;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ResponderResource extends Resource
{
    protected static ?string $model = Responder::class;

    protected static string|UnitEnum|null $navigationGroup = 'Agency';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLifebuoy;

    public static function form(Schema $schema): Schema
    {
        return ResponderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RespondersTable::configure($table);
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
            'index' => ListResponders::route('/'),
            'create' => CreateResponder::route('/create'),
            'edit' => EditResponder::route('/{record}/edit'),
        ];
    }
}
