<?php

namespace App\Filament\Resources\Incidents\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class IncidentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Synthese incident')
                    ->columns(4)
                    ->schema([
                        TextEntry::make('uuid')
                            ->label('Reference')
                            ->copyable(),
                        TextEntry::make('status')
                            ->label('Statut')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'verified' => 'info',
                                'active' => 'success',
                                'resolved' => 'gray',
                                'rejected' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('severity')
                            ->label('Priorite')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'low' => 'gray',
                                'medium' => 'warning',
                                'high' => 'danger',
                                'critical' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('reported_at')
                            ->label('Cree le')
                            ->dateTime(),
                    ]),

                Section::make('Informations principales')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('title')
                            ->label('Titre')
                            ->columnSpanFull(),
                        TextEntry::make('category.name')
                            ->label('Categorie'),
                        TextEntry::make('type.name')
                            ->label('Type d incident'),
                        TextEntry::make('reporter.email')
                            ->label('Declarant'),
                        TextEntry::make('location.address')
                            ->label('Localisation'),
                        TextEntry::make('latitude')
                            ->label('Latitude'),
                        TextEntry::make('longitude')
                            ->label('Longitude'),
                        TextEntry::make('description')
                            ->label('Description')
                            ->columnSpanFull(),
                    ]),

                Section::make('Operations liees')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('media_count')
                            ->label('Evidences')
                            ->state(fn ($record): int => $record->media()->count())
                            ->badge()
                            ->color('info'),
                        TextEntry::make('updates_count')
                            ->label('Mises a jour')
                            ->state(fn ($record): int => $record->updates()->count())
                            ->badge()
                            ->color('success'),
                        TextEntry::make('dispatches_count')
                            ->label('Affectations')
                            ->state(fn ($record): int => $record->dispatches()->count())
                            ->badge()
                            ->color('warning'),
                    ]),
            ]);
    }
}
