<?php

namespace App\Filament\Resources\MissingPeople\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MissingPersonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('reporter_id')
                    ->label('Declarant')
                    ->relationship('reporter', 'email')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('first_name')
                    ->label('Prenom')
                    ->required(),
                TextInput::make('last_name')
                    ->label('Nom')
                    ->required(),
                Select::make('gender')
                    ->label('Genre')
                    ->options([
                        'male' => 'Homme',
                        'female' => 'Femme',
                    ])
                    ->required(),
                TextInput::make('age')
                    ->label('Age'),
                FileUpload::make('photo')
                    ->label('Photo')
                    ->image()
                    ->directory('missing-people')
                    ->required(),
                TextInput::make('last_seen_location')
                    ->label('Derniere localisation connue'),
                TextInput::make('last_seen_latitude')
                    ->label('Latitude derniere localisation')
                    ->required()
                    ->numeric(),
                TextInput::make('last_seen_longitude')
                    ->label('Longitude derniere localisation')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('last_seen_at')
                    ->label('Vu pour la derniere fois le'),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'missing' => 'Disparu',
                        'found' => 'Retrouve',
                        'closed' => 'Cloture',
                    ])
                    ->required()
                    ->default('missing'),
            ]);
    }
}
