<?php

namespace App\Filament\Widgets;

use App\Models\SosAlert;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class LiveSosCounter
extends StatsOverviewWidget
{
    protected ?string $pollingInterval =
        '5s';

    public static function canView(): bool
    {
        return Auth::user()?->hasRole([
            'super_admin',
            'national_admin',
            'regional_admin',
        ]) ?? false;
    }

    protected function getStats(): array
    {
        return [

            Stat::make(
                'SOS Actifs',
                SosAlert::query()
                    ->where('status','active')
                    ->count()
            )
            ->color('danger')
        ];
    }
}