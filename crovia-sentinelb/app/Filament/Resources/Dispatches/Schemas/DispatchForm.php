<?php

namespace App\Filament\Resources\Dispatches\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DispatchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('incident_id')
                    ->label('Incident')
                    ->relationship('incident', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('agency_id')
                    ->label('Organisation')
                    ->relationship('agency', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('responder_id')
                    ->label('Intervenant')
                    ->relationship('responder', 'badge_number')
                    ->searchable()
                    ->preload(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'assigned' => 'Assigne',
                        'accepted' => 'Accepte',
                        'in_progress' => 'En cours',
                        'completed' => 'Termine',
                        'cancelled' => 'Annule',
                    ])
                    ->required()
                    ->default('assigned'),
                DateTimePicker::make('assigned_at')
                    ->required(),
                DateTimePicker::make('accepted_at'),
                DateTimePicker::make('completed_at'),
            ]);
    }
}
