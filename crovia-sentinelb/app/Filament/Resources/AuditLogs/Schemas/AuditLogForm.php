<?php

namespace App\Filament\Resources\AuditLogs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AuditLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Utilisateur')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload(),
                TextInput::make('action')
                    ->required(),
                Select::make('entity_type')
                    ->label('Entite')
                    ->options([
                        'Incident' => 'Incident',
                        'SosAlert' => 'Alerte SOS',
                        'Dispatch' => 'Affectation',
                        'User' => 'Utilisateur',
                        'Agency' => 'Organisation',
                    ])
                    ->searchable()
                    ->required(),
                TextInput::make('entity_id')
                    ->label('ID entite')
                    ->numeric(),
                TextInput::make('old_values'),
                TextInput::make('new_values'),
                TextInput::make('ip_address'),
            ]);
    }
}
