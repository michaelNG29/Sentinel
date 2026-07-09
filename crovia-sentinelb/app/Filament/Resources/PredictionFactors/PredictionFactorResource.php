<?php

namespace App\Filament\Resources\PredictionFactors;

use App\Filament\Resources\PredictionFactors\Pages\CreatePredictionFactor;
use App\Filament\Resources\PredictionFactors\Pages\EditPredictionFactor;
use App\Filament\Resources\PredictionFactors\Pages\ListPredictionFactors;
use App\Filament\Resources\PredictionFactors\Schemas\PredictionFactorForm;
use App\Filament\Resources\PredictionFactors\Tables\PredictionFactorsTable;
use App\Models\PredictionFactor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PredictionFactorResource extends Resource
{
    protected static ?string $model = PredictionFactor::class;

    protected static string|UnitEnum|null $navigationGroup = 'Predictions';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    public static function form(Schema $schema): Schema
    {
        return PredictionFactorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PredictionFactorsTable::configure($table);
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
            'index' => ListPredictionFactors::route('/'),
            'create' => CreatePredictionFactor::route('/create'),
            'edit' => EditPredictionFactor::route('/{record}/edit'),
        ];
    }
}
