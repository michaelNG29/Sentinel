<?php

namespace App\Filament\Resources\RiskZones\Schemas;

use App\Filament\Support\LocationFormFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RiskZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom')
                    ->required(),
                Select::make('risk_type')
                    ->label('Type de risque')
                    ->options([
                        'Crime' => 'Crime',
                        'flood' => 'Inondation',
                        'fire' => 'Incendie',
                        'Epidemic' => 'Epidemie',
                        'Terrorism' => 'Terrorisme',
                        'Accident' => 'Accident',
                        'Cyber Threat' => 'Cybermenace',
                    ])
                    ->required(),
                TextInput::make('risk_score')
                    ->label('Score')
                    ->numeric()
                    ->required(),
                Select::make('level')
                    ->label('Niveau')
                    ->options([
                        'low' => 'Faible',
                        'medium' => 'Moyen',
                        'hihg' => 'Eleve',
                        'critical' => 'Critique',
                    ])
                    ->required(),
                Textarea::make('description')
                    ->label('Description')
                    ->columnSpanFull(),
                Toggle::make('active')
                    ->label('Active')
                    ->default(true),
                LocationFormFields::section(required: true),
            ]);
    }
}
