<?php

namespace App\Filament\Resources\Districts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DistrictsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('region.name')
                    ->label('Region')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('city.name')
                    ->label('Ville')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('District')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('population')
                    ->label('Population')
                    ->numeric()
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
