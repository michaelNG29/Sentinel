<?php

namespace App\Filament\Resources\IncidentCategories;

use App\Filament\Resources\IncidentCategories\Pages\CreateIncidentCategory;
use App\Filament\Resources\IncidentCategories\Pages\EditIncidentCategory;
use App\Filament\Resources\IncidentCategories\Pages\ListIncidentCategories;
use App\Filament\Resources\IncidentCategories\Schemas\IncidentCategoryForm;
use App\Filament\Resources\IncidentCategories\Tables\IncidentCategoriesTable;
use App\Models\IncidentCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class IncidentCategoryResource extends Resource
{
    protected static ?string $model = IncidentCategory::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static string|UnitEnum|null $navigationGroup = 'Operation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    public static function form(Schema $schema): Schema
    {
        return IncidentCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IncidentCategoriesTable::configure($table);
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
            'index' => ListIncidentCategories::route('/'),
            'create' => CreateIncidentCategory::route('/create'),
            'edit' => EditIncidentCategory::route('/{record}/edit'),
        ];
    }
}
