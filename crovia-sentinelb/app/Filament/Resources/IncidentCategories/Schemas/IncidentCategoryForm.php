<?php

namespace App\Filament\Resources\IncidentCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class IncidentCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('icon'),
            ]);
    }
}
