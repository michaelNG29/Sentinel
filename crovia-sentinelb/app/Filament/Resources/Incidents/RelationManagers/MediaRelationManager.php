<?php

namespace App\Filament\Resources\Incidents\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MediaRelationManager extends RelationManager
{
    protected static string $relationship = 'media';

    protected static ?string $title = 'Evidences';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('file_type')
                    ->label('Type')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Video',
                        'audio' => 'Audio',
                    ])
                    ->required(),
                FileUpload::make('file_path')
                    ->label('Fichier')
                    ->directory('incident-media')
                    ->downloadable()
                    ->openable()
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('file_path')
            ->columns([
                TextColumn::make('file_type')
                    ->label('Type')
                    ->badge()
                    ->sortable(),
                TextColumn::make('file_path')
                    ->label('Fichier')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Ajoute le')
                    ->dateTime()
                    ->sortable(),
            ])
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
