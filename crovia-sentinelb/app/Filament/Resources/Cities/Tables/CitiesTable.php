<?php

namespace App\Filament\Resources\Cities\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('country.name')
                    ->label('Pays')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Ville')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('postal_code')
                    ->label('Code postal')
                    ->searchable(),

                TextColumn::make('population')
                    ->label('Population')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('districts_count')
                    ->counts('districts')
                    ->label('Districts')
                    ->sortable(),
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
