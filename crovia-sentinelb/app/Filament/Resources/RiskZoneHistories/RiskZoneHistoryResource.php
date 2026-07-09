<?php

namespace App\Filament\Resources\RiskZoneHistories;

use App\Filament\Resources\RiskZoneHistories\Pages\CreateRiskZoneHistory;
use App\Filament\Resources\RiskZoneHistories\Pages\EditRiskZoneHistory;
use App\Filament\Resources\RiskZoneHistories\Pages\ListRiskZoneHistories;
use App\Filament\Resources\RiskZoneHistories\Schemas\RiskZoneHistoryForm;
use App\Filament\Resources\RiskZoneHistories\Tables\RiskZoneHistoriesTable;
use App\Models\RiskZoneHistory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RiskZoneHistoryResource extends Resource
{
    protected static ?string $model = RiskZoneHistory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    public static function form(Schema $schema): Schema
    {
        return RiskZoneHistoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RiskZoneHistoriesTable::configure($table);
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
            'index' => ListRiskZoneHistories::route('/'),
            'create' => CreateRiskZoneHistory::route('/create'),
            'edit' => EditRiskZoneHistory::route('/{record}/edit'),
        ];
    }
}
