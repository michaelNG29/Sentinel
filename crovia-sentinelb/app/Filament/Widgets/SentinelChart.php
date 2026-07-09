<?php

namespace App\Filament\Widgets;

use App\Models\Incident;
use App\Models\SosAlert;
use App\Models\Agency;
use App\Models\MedicalEmergency;
use App\Models\Dispatch;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SentinelChart extends StatsOverviewWidget
{
     public static function canAccess(): bool
    {
        return Auth::user()?->hasRole('national_admin') ?? false;
    }

    public static function canView(): bool
    {
        return Auth::user()?->hasRole([
            'super_admin',
            'national_admin',
            'regional_admin',
        ]) ?? false;
    }
    protected static ?int $navigationSort = 1;
    protected int|string|array $columnSpan = 3;
    protected function getStats(): array
    {
        return [
            $this->incidentStat(),
            $this->sosAlertStat(),
            $this->emergencyStat(),
            $this->userStat(),
            $this->agencyStat(),
            $this->dispatchStat(),
        ];
    }

    //incident chart
    private function incidentStat(): Stat
    {

    $currentMonth = Incident::query()
        ->whereMonth('created_at', '=', now()->month, 'and')
        ->count();

    $previousMonth = Incident::query()
        ->whereMonth(
            'created_at',
            '=',
            now()->subMonth()->month,
            'and'
        )
        ->count();

    $variation = $previousMonth > 0
        ? (($currentMonth - $previousMonth)
            / $previousMonth) * 100
        : 100;

    $trend = [];

    for ($i = 5; $i >= 0; $i--) {

        $trend[] = Incident::query()
            ->whereMonth(
                'created_at',
                '=',
                now()->subMonths($i)->month,
                'and'
            )
            ->count();
    }

    return Stat::make(
            'Incidents',
            number_format($currentMonth)
        )
        ->icon('heroicon-o-exclamation-triangle')
        ->color('danger')
        ->description(
            round($variation,1).' % ce mois'
        )
        ->descriptionIcon(
            $variation >= 0
                ? 'heroicon-m-arrow-trending-up'
                : 'heroicon-m-arrow-trending-down'
        )
        ->color(
            $variation >= 0
                ? 'success'
                : 'danger'
        )
        ->chart($trend);
    }

    //sosAlert chart
      private function sosAlertStat(): Stat
    {

    $currentMonth = sosAlert::query()
        ->whereMonth('created_at', '=', now()->month, 'and')
        ->count();

    $previousMonth = sosAlert::query()
        ->whereMonth(
            'created_at',
            '=',
            now()->subMonth()->month,
            'and'
        )
        ->count();

    $variation = $previousMonth > 0
        ? (($currentMonth - $previousMonth)
            / $previousMonth) * 100
        : 100;

    $trend = [];

    for ($i = 5; $i >= 0; $i--) {

        $trend[] = sosAlert::query()
            ->whereMonth(
                'created_at',
                '=',
                now()->subMonths($i)->month,
                'and'
            )
            ->count();
    }

    return Stat::make(
            'Sos Alert',
            number_format($currentMonth)
        )
        ->icon('heroicon-o-bell')
        ->color('warning')
        ->description(
            round($variation,1).' % ce mois'
        )
        ->descriptionIcon(
            $variation >= 0
                ? 'heroicon-m-arrow-trending-up'
                : 'heroicon-m-arrow-trending-down'
        )
        ->color(
            $variation >= 0
                ? 'success'
                : 'danger'
        )
        ->chart($trend);
    }

    //MedicalEmergency chart
      private function emergencyStat(): Stat
    {

    $currentMonth = MedicalEmergency::query()
        ->whereMonth('created_at', '=', now()->month, 'and')
        ->count();

    $previousMonth = MedicalEmergency::query()
        ->whereMonth(
            'created_at',
            '=',
            now()->subMonth()->month,
            'and'
        )
        ->count();

    $variation = $previousMonth > 0
        ? (($currentMonth - $previousMonth)
            / $previousMonth) * 100
        : 100;

    $trend = [];

    for ($i = 5; $i >= 0; $i--) {

        $trend[] = MedicalEmergency::query()
            ->whereMonth(
                'created_at',
                '=',
                now()->subMonths($i)->month,
                'and'
            )
            ->count();
    }

    return Stat::make(
            'Medical Emergency',
            number_format($currentMonth)
        )
        ->description(
            round($variation,1).' % ce mois'
        )
        ->descriptionIcon(
            $variation >= 0
                ? 'heroicon-m-arrow-trending-up'
                : 'heroicon-m-arrow-trending-down'
        )
        ->color(
            $variation >= 0
                ? 'success'
                : 'danger'
        )
        ->chart($trend);
    }

    //users chart
      private function userStat(): Stat
    {

    $currentMonth = user::query()
        ->whereMonth('created_at', '=', now()->month, 'and')
        ->count();

    $previousMonth = user::query()
        ->whereMonth(
            'created_at',
            '=',
            now()->subMonth()->month,
            'and'
        )
        ->count();

    $variation = $previousMonth > 0
        ? (($currentMonth - $previousMonth)
            / $previousMonth) * 100
        : 100;

    $trend = [];

    for ($i = 5; $i >= 0; $i--) {

        $trend[] = user::query()
            ->whereMonth(
                'created_at',
                '=',
                now()->subMonths($i)->month,
                'and'
            )
            ->count();
    }

    return Stat::make(
            'users',
            number_format($currentMonth)
        )
        ->icon('heroicon-o-user')
        ->color('info')
        ->description(
            round($variation,1).' % ce mois'
        )
        ->descriptionIcon(
            $variation >= 0
                ? 'heroicon-m-arrow-trending-up'
                : 'heroicon-m-arrow-trending-down'
        )
        ->color(
            $variation >= 0
                ? 'success'
                : 'danger'
        )
        ->chart($trend);
    }

    //agency chart
      private function agencyStat(): Stat
    {

    $currentMonth = agency::query()
        ->whereMonth('created_at', '=', now()->month, 'and')
        ->count();

    $previousMonth = agency::query()
        ->whereMonth(
            'created_at',
            '=',
            now()->subMonth()->month,
            'and'
        )
        ->count();

    $variation = $previousMonth > 0
        ? (($currentMonth - $previousMonth)
            / $previousMonth) * 100
        : 100;

    $trend = [];

    for ($i = 5; $i >= 0; $i--) {

        $trend[] = agency::query()
            ->whereMonth(
                'created_at',
                '=',
                now()->subMonths($i)->month,
                'and'
            )
            ->count();
    }

    return Stat::make(
            'agency',
            number_format($currentMonth)
        )
        ->description(
            round($variation,1).' % ce mois'
        )
        ->descriptionIcon(
            $variation >= 0
                ? 'heroicon-m-arrow-trending-up'
                : 'heroicon-m-arrow-trending-down'
        )
        ->color(
            $variation >= 0
                ? 'success'
                : 'danger'
        )
        ->chart($trend);
    }

    //dispatch chart
      private function dispatchStat(): Stat
    {

    $currentMonth = dispatch::query()
        ->whereMonth('created_at', '=', now()->month, 'and')
        ->count();

    $previousMonth = dispatch::query()
        ->whereMonth(
            'created_at',
            '=',
            now()->subMonth()->month,
            'and'
        )
        ->count();

    $variation = $previousMonth > 0
        ? (($currentMonth - $previousMonth)
            / $previousMonth) * 100
        : 100;

    $trend = [];

    for ($i = 5; $i >= 0; $i--) {

        $trend[] = dispatch::query()
            ->whereMonth(
                'created_at',
                '=',
                now()->subMonths($i)->month,
                'and'
            )
            ->count();
    }

    return Stat::make(
            'dispatch',
            number_format($currentMonth)
        )
        ->description(
            round($variation,1).' % ce mois'
        )
        ->descriptionIcon(
            $variation >= 0
                ? 'heroicon-m-arrow-trending-up'
                : 'heroicon-m-arrow-trending-down'
        )
        ->color(
            $variation >= 0
                ? 'success'
                : 'danger'
        )
        ->chart($trend);
    }
}