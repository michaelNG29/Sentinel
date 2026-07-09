<?php

namespace App\Filament\Resources\Settings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('app_name')
                    ->label('Application')
                    ->searchable(),
                TextColumn::make('country.name')
                    ->label('Pays par defaut')
                    ->searchable(),
                TextColumn::make('support_email')
                    ->label('Email support')
                    ->searchable(),
                IconColumn::make('enable_registration')
                    ->label('Inscription')
                    ->boolean(),
                IconColumn::make('enable_sos')
                    ->label('SOS')
                    ->boolean(),
                IconColumn::make('enable_predictions')
                    ->label('Predictions')
                    ->boolean(),
                IconColumn::make('maintenance_mode')
                    ->label('Maintenance')
                    ->boolean(),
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
            ->toolbarActions([]);
    }
}
