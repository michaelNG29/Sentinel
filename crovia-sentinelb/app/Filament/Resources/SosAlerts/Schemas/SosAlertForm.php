<?php

namespace App\Filament\Resources\SosAlerts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SosAlertForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Utilisateur')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('latitude')
                    ->label('Latitude')
                    ->required()
                    ->numeric(),
                TextInput::make('longitude')
                    ->label('Longitude')
                    ->required()
                    ->numeric(),
                Select::make('emergency_type')
                    ->label('Type urgence')
                    ->options([
                        'medical' => 'Medicale',
                        'fire' => 'Incendie',
                        'crime' => 'Crime',
                        'accident' => 'Accident',
                        'other' => 'Autre',
                    ])
                    ->required(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'handled' => 'Traitee',
                        'closed' => 'Cloturee',
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }
}
