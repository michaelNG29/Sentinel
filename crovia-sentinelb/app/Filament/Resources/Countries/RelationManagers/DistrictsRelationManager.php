<?php

namespace App\Filament\Resources\Countries\RelationManagers;

use App\Models\City;
use App\Models\District;
use App\Models\Region;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class DistrictsRelationManager extends RelationManager
{
    protected static string $relationship = 'districts';

    protected static ?string $title = 'Districts';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('region_id')
                    ->label('Region')
                    ->options(fn (): array => Region::query()
                        ->where('country_id', $this->getOwnerRecord()->getKey())
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('city_id')
                    ->label('Ville')
                    ->options(fn (): array => City::query()
                        ->where('country_id', $this->getOwnerRecord()->getKey())
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('name')
                    ->label('Nom')
                    ->required()
                    ->maxLength(255),

                TextInput::make('population')
                    ->label('Population')
                    ->numeric(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label('District')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('region.name')
                    ->label('Region')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('city.name')
                    ->label('Ville')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('population')
                    ->label('Population')
                    ->numeric()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->using(fn (array $data): Model => District::create($data)),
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
