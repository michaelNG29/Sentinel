<?php

namespace App\Filament\Resources\Incidents\Tables;

use App\Filament\Resources\Incidents\IncidentResource;
use App\Models\Incident;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class IncidentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('uuid')
                    ->label('Reference')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Incident')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type.name')
                    ->label('Type')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Categorie')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('location.address')
                    ->label('Localisation')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('agency.name')
                    ->label('Autorite')
                    ->placeholder('A affecter')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('severity')
                    ->label('Priorite')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'low' => 'Faible',
                        'medium' => 'Moyenne',
                        'high' => 'Elevee',
                        'critical' => 'Critique',
                        default => ucfirst((string) $state),
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'low' => 'gray',
                        'medium' => 'warning',
                        'high' => 'danger',
                        'critical' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'pending' => 'En attente',
                        'verified' => 'Valide',
                        'active' => 'Actif',
                        'resolved' => 'Cloture',
                        'rejected' => 'Rejete',
                        default => ucfirst((string) $state),
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'verified' => 'info',
                        'active' => 'success',
                        'resolved' => 'gray',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('media_count')
                    ->counts('media')
                    ->label('Evidences')
                    ->sortable(),
                TextColumn::make('updates_count')
                    ->counts('updates')
                    ->label('Mises a jour')
                    ->sortable(),
                TextColumn::make('dispatches_count')
                    ->counts('dispatches')
                    ->label('Affectations')
                    ->sortable(),
                TextColumn::make('reported_at')
                    ->label('Signale le')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('resolved_at')
                    ->label('Resolue le')
                    ->dateTime()
                    ->sortable(),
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
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'verified' => 'Verifie',
                        'active' => 'Actif',
                        'rejected' => 'Rejete',
                        'resolved' => 'Resolue',
                    ]),
                SelectFilter::make('severity')
                    ->label('Priorite')
                    ->options([
                        'low' => 'Faible',
                        'medium' => 'Moyenne',
                        'high' => 'Elevee',
                        'critical' => 'Critique',
                    ]),
                SelectFilter::make('agency_id')
                    ->label('Autorite')
                    ->relationship('agency', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Action::make('verify')
                    ->label('Valider')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Incident $record): bool => $record->status === 'pending')
                    ->action(function (Incident $record): void {
                        $record->update(['status' => 'verified']);

                        Notification::make()
                            ->title('Incident valide par l agence')
                            ->success()
                            ->send();
                    }),
                Action::make('activate')
                    ->label('Activer')
                    ->icon('heroicon-o-bolt')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->visible(fn (Incident $record): bool => in_array($record->status, ['pending', 'verified'], true))
                    ->action(function (Incident $record): void {
                        $record->update(['status' => 'active']);

                        Notification::make()
                            ->title('Incident active')
                            ->success()
                            ->send();
                    }),
                Action::make('resolve')
                    ->label('Cloturer')
                    ->icon('heroicon-o-lock-closed')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->visible(fn (Incident $record): bool => in_array($record->status, ['verified', 'active'], true))
                    ->action(function (Incident $record): void {
                        $record->update([
                            'status' => 'resolved',
                            'resolved_at' => now(),
                        ]);

                        Notification::make()
                            ->title('Incident cloture')
                            ->success()
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Rejeter')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Incident $record): bool => in_array($record->status, ['pending', 'verified'], true))
                    ->action(function (Incident $record): void {
                        $record->update(['status' => 'rejected']);

                        Notification::make()
                            ->title('Incident rejete')
                            ->danger()
                            ->send();
                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->recordUrl(fn ($record): string => IncidentResource::getUrl('view', ['record' => $record]))
            ->defaultSort('reported_at', 'desc')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
