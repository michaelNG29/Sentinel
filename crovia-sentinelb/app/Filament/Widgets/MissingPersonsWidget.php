<?php

namespace App\Filament\Widgets;

use App\Models\MissingPerson;
use Filament\Tables;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class MissingPersonsWidget extends TableWidget
{
    protected static ?string $heading =
        '👶 Personnes Disparues';

    protected int|string|array $columnSpan = 1;

    public static function canView(): bool
    {
        return Auth::user()?->hasRole([
            'super_admin',
            'national_admin',
            'regional_admin',
        ]) ?? false;
    }
    
    protected function getTableQuery(): Builder
    {
        return MissingPerson::query()
            ->latest();
    }

    protected function getTableColumns(): array
    {
        return [

            Tables\Columns\TextColumn::make('full_name'),

            Tables\Columns\TextColumn::make('age'),

            Tables\Columns\TextColumn::make('status')
                ->badge(),

            Tables\Columns\TextColumn::make('created_at')
                ->since(),
        ];
    }
}