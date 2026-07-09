<?php

namespace App\Filament\Widgets;

use App\Models\Incident;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Widgets\TableWidget;
use Filament\Tables;

class RealtimeAlerts extends TableWidget
{
    protected int|string|array $columnSpan = 1;
    protected static ?string $heading =
        '🚨 Alertes Temps Réel';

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
            ->where('severity', 'high')
            ->orWhere('severity', 'critical')
            ->latest();
    }

    protected function getTableColumns(): array
    {
        return [

            Tables\Columns\TextColumn::make('title'),//->limite(30),

            Tables\Columns\TextColumn::make('type.name')->label('type'),

            Tables\Columns\TextColumn::make('severity')->badge(),

            Tables\Columns\TextColumn::make('created_at')->since(),
        ];
    }
}