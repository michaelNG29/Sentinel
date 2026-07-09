<?php

namespace App\Filament\Resources\IncidentMedia\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class IncidentMediaForm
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
                Select::make('file_type')
                    ->label('Type')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Video',
                        'audio' => 'Audio',
                    ])
                    ->required(),
                FileUpload::make('file_path')
                    ->label('Fichier')
                    ->directory('incident-media')
                    ->downloadable()
                    ->openable()
                    ->required(),
            ]);
    }
}
