<?php

namespace App\Filament\Resources\Regions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RegionsTable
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
                    ->label('Région')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('cities_count')
                    ->counts('cities')
                    ->label('Villes')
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
