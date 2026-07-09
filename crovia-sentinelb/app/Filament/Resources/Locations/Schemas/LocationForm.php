<?php

namespace App\Filament\Resources\Locations\Schemas;

use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Lieu')
                    ->description('Cette ressource sert surtout a corriger ou preparer des lieux. Les incidents, SOS, rapports et autorites peuvent creer leur localisation automatiquement.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('address')
                            ->label('Adresse ou point de repere')
                            ->placeholder('Ex. Ngousso, Yaounde')
                            ->required()
                            ->maxLength(255),

                        Select::make('country_id')
                            ->label('Pays')
                            ->relationship('country', 'name')
                            ->searchable()
                            ->preload(),

                        Select::make('region_id')
                            ->label('Region')
                            ->relationship('region', 'name')
                            ->searchable()
                            ->preload(),

                        Select::make('city_id')
                            ->label('Ville')
                            ->relationship('city', 'name')
                            ->searchable()
                            ->preload(),

                        Select::make('district_id')
                            ->label('District')
                            ->relationship('district', 'name')
                            ->searchable()
                            ->preload(),

                        TextInput::make('latitude')
                            ->label('Latitude')
                            ->numeric()
                            ->helperText('Optionnel si le geocodage retrouve l adresse.'),

                        TextInput::make('longitude')
                            ->label('Longitude')
                            ->numeric()
                            ->helperText('Optionnel si le geocodage retrouve l adresse.'),

                        Placeholder::make('coordinates_help')
                            ->label('Coordonnees')
                            ->content('Si vous connaissez la position GPS, renseignez-la. Sinon le systeme tente de la deduire depuis l adresse.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
