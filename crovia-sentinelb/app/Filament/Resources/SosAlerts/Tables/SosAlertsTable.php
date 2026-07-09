<?php

namespace App\Filament\Resources\SosAlerts\Tables;

use App\Models\SosAlert;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SosAlertsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('citizen')
                    ->label('Utilisateur')
                    ->state(function (SosAlert $record): string {
                        $name = trim((string) ($record->user?->first_name ?? '') . ' ' . (string) ($record->user?->last_name ?? ''));

                        return $name !== '' ? $name : ($record->user?->email ?? 'Compte inconnu');
                    })
                    ->placeholder('Compte inconnu')
                    ->searchable(false),
                TextColumn::make('user.phone')
                    ->label('Telephone')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('agency.name')
                    ->label('Autorite')
                    ->placeholder('A affecter')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('coordinates')
                    ->label('Position')
                    ->state(fn ($record): string => trim(($record->latitude ?? '-') . ', ' . ($record->longitude ?? '-'))),
                TextColumn::make('emergency_type')
                    ->label('Type urgence')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'medical' => 'Medical',
                        'fire' => 'Incendie',
                        'crime' => 'Securite',
                        'accident' => 'Accident',
                        'other' => 'Autre',
                        default => ucfirst((string) $state),
                    })
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'pending' => 'En attente',
                        'handled' => 'Pris en charge',
                        'closed' => 'Cloture',
                        default => ucfirst((string) $state),
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'handled' => 'success',
                        'closed' => 'gray',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Declare le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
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
                        'handled' => 'Pris en charge',
                        'closed' => 'Cloture',
                    ]),
                SelectFilter::make('emergency_type')
                    ->label('Type urgence')
                    ->options([
                        'medical' => 'Medical',
                        'fire' => 'Incendie',
                        'crime' => 'Securite',
                        'accident' => 'Accident',
                        'other' => 'Autre',
                    ]),
                SelectFilter::make('agency_id')
                    ->label('Autorite')
                    ->relationship('agency', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Action::make('handle')
                    ->label('Prendre en charge')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (SosAlert $record): bool => $record->status === 'pending')
                    ->action(function (SosAlert $record): void {
                        $record->update(['status' => 'handled']);

                        Notification::make()
                            ->title('SOS pris en charge')
                            ->success()
                            ->send();
                    }),
                Action::make('close')
                    ->label('Cloturer')
                    ->icon('heroicon-o-lock-closed')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->visible(fn (SosAlert $record): bool => in_array($record->status, ['pending', 'handled'], true))
                    ->action(function (SosAlert $record): void {
                        $record->update(['status' => 'closed']);

                        Notification::make()
                            ->title('SOS cloture')
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
