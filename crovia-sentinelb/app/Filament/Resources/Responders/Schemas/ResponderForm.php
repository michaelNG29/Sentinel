<?php

namespace App\Filament\Resources\Responders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ResponderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('agency_id')
                    ->label('Organisation')
                    ->relationship('agency', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('user_id')
                    ->label('Utilisateur')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('badge_number'),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'active' => 'Actif',
                        'busy' => 'Occupe',
                        'offline' => 'Hors ligne',
                    ])
                    ->required()
                    ->default('active'),
            ]);
    }
}
