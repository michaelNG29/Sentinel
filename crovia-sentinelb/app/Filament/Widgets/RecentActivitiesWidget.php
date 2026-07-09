<?php

namespace App\Filament\Widgets;

use App\Models\Incident;
use Filament\Tables;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class RecentActivitiesWidget extends TableWidget
{
    protected static ?string $heading =
        'Activités Récentes';

    protected int|string|array $columnSpan = '1';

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
        return Incident::query()
            ->with(['reporter', 'type'])
            ->latest();
    }

    protected function getTableColumns(): array
    {
        return [

            Tables\Columns\TextColumn::make('title')
                ->searchable(),

            Tables\Columns\TextColumn::make('type.name')
                ->label('Type'),

            Tables\Columns\TextColumn::make('reporter.first_name')
                ->label('Citoyen'),

            Tables\Columns\BadgeColumn::make('severity'),

            Tables\Columns\BadgeColumn::make('status'),

            Tables\Columns\TextColumn::make('created_at')
                ->since(),
        ];
    }
}