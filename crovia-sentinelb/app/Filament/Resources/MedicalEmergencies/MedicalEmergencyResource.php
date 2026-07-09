<?php

namespace App\Filament\Resources\MedicalEmergencies;

use App\Filament\Resources\MedicalEmergencies\Pages\CreateMedicalEmergency;
use App\Filament\Resources\MedicalEmergencies\Pages\EditMedicalEmergency;
use App\Filament\Resources\MedicalEmergencies\Pages\ListMedicalEmergencies;
use App\Filament\Resources\MedicalEmergencies\Schemas\MedicalEmergencyForm;
use App\Filament\Resources\MedicalEmergencies\Tables\MedicalEmergenciesTable;
use App\Models\MedicalEmergency;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class MedicalEmergencyResource extends Resource
{
    protected static ?string $model = MedicalEmergency::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static string|UnitEnum|null $navigationGroup = 'Operations';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    public static function form(Schema $schema): Schema
    {
        return MedicalEmergencyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MedicalEmergenciesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->visibleTo(Auth::user());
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
            'index' => ListMedicalEmergencies::route('/'),
            'create' => CreateMedicalEmergency::route('/create'),
            'edit' => EditMedicalEmergency::route('/{record}/edit'),
        ];
    }
}
