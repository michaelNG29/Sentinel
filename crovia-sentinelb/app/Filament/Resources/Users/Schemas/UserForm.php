<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('last_name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                TextInput::make('birth_date'),
                Select::make('gender')
                    ->options([
                        'male' => 'Homme',
                        'female' => 'Femme',
                        'other' => 'Autre',
                    ])
                    ->required(),
                FileUpload::make('avatar')
                    ->label('Photo de profil')
                    ->image()
                    ->directory('avatars'),
                Select::make('agency_id')
                    ->label('Organisation')
                    ->relationship('agency', 'name')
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
                DateTimePicker::make('phone_verified_at'),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'active' => 'Actif',
                        'inactive' => 'Inactif',
                        'suspended' => 'Suspendu',
                    ])
                    ->required()
                    ->default('active'),
            ]);
    }
}
