<?php

namespace App\Filament\Resources\Incidents\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DispatchesRelationManager extends RelationManager
{
    protected static string $relationship = 'dispatches';

    protected static ?string $title = 'Affectations';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('agency_id')
                    ->label('Organisation')
                    ->relationship('agency', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('responder_id')
                    ->label('Intervenant')
                    ->relationship('responder', 'badge_number')
                    ->searchable()
                    ->preload(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'assigned' => 'Assignee',
                        'accepted' => 'Acceptee',
                        'in_progress' => 'En cours',
                        'completed' => 'Terminee',
                        'cancelled' => 'Annulee',
                    ])
                    ->default('assigned')
                    ->required(),
                DateTimePicker::make('assigned_at')
                    ->label('Assignee le')
                    ->required(),
                DateTimePicker::make('accepted_at')
                    ->label('Acceptee le'),
                DateTimePicker::make('completed_at')
                    ->label('Terminee le'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('status')
            ->columns([
                TextColumn::make('agency.name')
                    ->label('Organisation')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('responder.badge_number')
                    ->label('Intervenant')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'assigned' => 'warning',
                        'accepted' => 'info',
                        'in_progress' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('assigned_at')
                    ->label('Assignee le')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('accepted_at')
                    ->label('Acceptee le')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('completed_at')
                    ->label('Terminee le')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('assigned_at', 'desc')
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
