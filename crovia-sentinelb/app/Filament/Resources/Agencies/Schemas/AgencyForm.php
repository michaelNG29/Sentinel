<?php

namespace App\Filament\Resources\Agencies\Schemas;

use App\Filament\Support\LocationFormFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AgencyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom')
                    ->required(),
                Select::make('type')
                    ->label('Type')
                    ->options([
                        'police' => 'Police',
                        'gendarmerie' => 'Gendarmerie',
                        'fire_brigade' => 'Sapeurs-pompiers',
                        'hospital' => 'Hopital',
                        'civil_protection' => 'Protection civile',
                        'municipality' => 'Municipalite',
                        'utility_company' => 'Service public',
                    ])
                    ->required(),
                TextInput::make('phone')
                    ->label('Telephone')
                    ->tel(),
                LocationFormFields::section(required: true),
            ]);
    }
}
