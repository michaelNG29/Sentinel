<?php

namespace App\Filament\Resources\Countries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CountriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Pays')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('capital')
                    ->label('Capitale')
                    ->searchable(),

                TextColumn::make('regions_count')
                    ->counts('regions')
                    ->label('Régions')
                    ->sortable(),

                TextColumn::make('cities_count')
                    ->counts('cities')
                    ->label('Villes')
                    ->sortable(),

                TextColumn::make('districts_count')
                    ->counts('districts')
                    ->label('Districts')
                    ->sortable(),

                IconColumn::make('status')
                    ->label('Actif')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
