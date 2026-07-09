<?php

namespace App\Filament\Widgets;

use App\Models\MedicalEmergency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Widgets\TableWidget;
use Filament\Tables;

class MedicalEmergencyWidget extends TableWidget
{
    protected int|string|array $columnSpan = 1;
    protected static ?string $heading =
        '🚑 Urgences Médicales';

    protected function getTableQuery(): Builder
    {
        return MedicalEmergency::query()
            ->latest();
    }

    public static function canView(): bool
    {
        return Auth::user()?->hasRole([
            'super_admin',
            'national_admin',
            'regional_admin',
        ]) ?? false;
    }

    protected function getTableColumns(): array
    {
        return [

            Tables\Columns\TextColumn::make(
                'emergency_type'
            ),

            Tables\Columns\TextColumn::make(
                'severity'
            )->badge(),

            Tables\Columns\TextColumn::make(
                'status'
            )->badge(),

            Tables\Columns\TextColumn::make(
                'created_at'
            )->since(),
        ];
    }
}