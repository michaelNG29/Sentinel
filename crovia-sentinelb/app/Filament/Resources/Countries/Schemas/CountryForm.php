<?php

namespace App\Filament\Resources\Countries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CountryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom')
                    ->required()
                    ->maxLength(255),

                TextInput::make('iso2')
                    ->label('ISO 2')
                    ->maxLength(2),

                TextInput::make('iso3')
                    ->label('ISO 3')
                    ->maxLength(3),

                TextInput::make('phone_code')
                    ->label('Indicatif téléphonique')
                    ->maxLength(255),

                TextInput::make('currency')
                    ->label('Devise')
                    ->maxLength(255),

                TextInput::make('capital')
                    ->label('Capitale')
                    ->maxLength(255),

                FileUpload::make('flag')
                    ->label('Drapeau')
                    ->image()
                    ->directory('flags'),

                Toggle::make('status')
                    ->label('Actif')
                    ->default(true),
            ]);
    }
}
