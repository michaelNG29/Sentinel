<?php

namespace App\Filament\Resources\MissingPeople\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MissingPeopleTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reporter.email')
                    ->label('Declarant')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('first_name')
                    ->label('Prenom')
                    ->searchable(),
                TextColumn::make('last_name')
                    ->label('Nom')
                    ->searchable(),
                TextColumn::make('gender')
                    ->label('Genre')
                    ->searchable(),
                TextColumn::make('age')
                    ->label('Age')
                    ->searchable(),
                ImageColumn::make('photo')
                    ->label('Photo'),
                TextColumn::make('last_seen_location')
                    ->label('Derniere localisation')
                    ->searchable(),
                TextColumn::make('last_seen_coordinates')
                    ->label('Coordonnees')
                    ->state(fn ($record): string => trim(($record->last_seen_latitude ?? '-') . ', ' . ($record->last_seen_longitude ?? '-'))),
                TextColumn::make('last_seen_at')
                    ->label('Vu le')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
