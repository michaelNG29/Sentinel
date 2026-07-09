<?php

namespace App\Filament\Resources\Notifications\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class NotificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('agency_id')
                    ->label('Autorite')
                    ->relationship('agency', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('title')
                    ->label('Titre')
                    ->maxLength(255),
                Textarea::make('message')
                    ->label('Message')
                    ->columnSpanFull(),
                TextInput::make('recipient')
                    ->label('Destinataire')
                    ->maxLength(255),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'sent' => 'Envoyee',
                        'failed' => 'Echec',
                    ])
                    ->default('pending'),
                Toggle::make('is_read')
                    ->label('Lue')
                    ->default(false),
            ]);
    }
}
