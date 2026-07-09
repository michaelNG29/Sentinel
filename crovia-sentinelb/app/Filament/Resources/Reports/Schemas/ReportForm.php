<?php

namespace App\Filament\Resources\Reports\Schemas;

use App\Filament\Support\LocationFormFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('reporter_id')
                    ->label('Declarant')
                    ->relationship('reporter', 'email')
                    ->searchable()
                    ->preload(),
                TextInput::make('title')
                    ->label('Titre')
                    ->required(),
                Select::make('category')
                    ->label('Categorie')
                    ->options([
                        'incident' => 'Incident',
                        'medical' => 'Medical',
                        'security' => 'Securite',
                        'traffic' => 'Circulation',
                        'other' => 'Autre',
                    ])
                    ->required(),
                Select::make('priority')
                    ->label('Priorite')
                    ->options([
                        'low' => 'Faible',
                        'medium' => 'Moyenne',
                        'high' => 'Elevee',
                        'critical' => 'Critique',
                    ])
                    ->default('medium')
                    ->required(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'reviewed' => 'Revise',
                        'approved' => 'Approuve',
                        'rejected' => 'Rejete',
                    ])
                    ->default('pending')
                    ->required(),
                Textarea::make('description')
                    ->label('Description')
                    ->required()
                    ->columnSpanFull(),
                LocationFormFields::section(required: true),
            ]);
    }
}
