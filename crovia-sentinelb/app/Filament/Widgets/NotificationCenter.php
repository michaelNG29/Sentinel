<?php

namespace App\Filament\Widgets;

use App\Models\NotificationLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Tables;
use Filament\Widgets\TableWidget;

class NotificationCenter extends TableWidget
{
    protected static ?string $heading =
        '🔔 Notifications';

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
        return NotificationLog::query()
            ->latest();
    }

    protected function getTableColumns(): array
    {
        return [

            Tables\Columns\TextColumn::make(
                'title'
            ),

            Tables\Columns\TextColumn::make(
                'created_at'
            )->since(),
        ];
    }
}