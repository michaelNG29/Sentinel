<?php

namespace App\Filament\Resources\Locations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LocationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('country.name')
                    ->label('Pays')
                    ->searchable(),
                TextColumn::make('region.name')
                    ->label('Region')
                    ->searchable(),
                TextColumn::make('city.name')
                    ->label('Ville')
                    ->searchable(),
                TextColumn::make('district.name')
                    ->label('District')
                    ->searchable(),
                TextColumn::make('address')
                    ->label('Adresse')
                    ->searchable(),
                TextColumn::make('coordinates')
                    ->label('Coordonnees')
                    ->state(fn ($record): string => trim(($record->latitude ?? '-') . ', ' . ($record->longitude ?? '-'))),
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
