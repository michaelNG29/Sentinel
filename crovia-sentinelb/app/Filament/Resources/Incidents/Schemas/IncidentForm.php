<?php

namespace App\Filament\Resources\Incidents\Schemas;

use App\Filament\Support\LocationFormFields;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class IncidentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations principales')
                    ->columns(2)
                    ->schema([
                        TextInput::make('uuid')
                            ->label('Reference')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(255),

                        Select::make('reporter_id')
                            ->label('Declarant')
                            ->relationship('reporter', 'email')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('incident_category_id')
                            ->label('Categorie')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('incident_type_id')
                            ->label('Type d incident')
                            ->relationship('type', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('severity')
                            ->label('Priorite')
                            ->options([
                                'low' => 'Faible',
                                'medium' => 'Moyenne',
                                'high' => 'Elevee',
                                'critical' => 'Critique',
                            ])
                            ->required()
                            ->default('medium'),

                        Select::make('status')
                            ->label('Statut')
                            ->options([
                                'pending' => 'En attente',
                                'verified' => 'Verifie',
                                'active' => 'Actif',
                                'rejected' => 'Rejete',
                                'resolved' => 'Resolue',
                            ])
                            ->required()
                            ->default('pending'),

                        DateTimePicker::make('reported_at')
                            ->label('Signale le')
                            ->default(now())
                            ->required(),

                        DateTimePicker::make('resolved_at')
                            ->label('Resolue le'),

                        Textarea::make('description')
                            ->label('Description')
                            ->required()
                            ->columnSpanFull(),
                    ]),
                LocationFormFields::section(required: true),
            ]);
    }
}
