<?php

namespace App\Filament\Pages;

use App\Models\Incident;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class NationalAdminDashboard extends SuperAdminDashboard
{
    protected static ?string $title = 'Centre de Commandement';
    public function getColumns(): int|array
    {
        return 3;
    }
    protected string $view = 'filament.pages.dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\SentinelChart::class,
            \App\Filament\Widgets\LiveSosCounter::class,
        ];
    }

    public function getWidgets(): array
    {
        Incident::whereCountryId(
            Auth::user()->country_id
        )->count();

        return [
            \App\Filament\Widgets\StatsOverview::class,
            \App\Filament\Widgets\IncidentDistributionChart::class,
            \App\Filament\Widgets\IncidentStatusChart::class,
            \App\Filament\Widgets\RiskRegionsChart::class,
            \App\Filament\Widgets\IncidentMapWidget::class,
            \App\Filament\Widgets\CameroonMapWidget::class,
            \App\Filament\Widgets\RealtimeAlerts::class,
            \App\Filament\Widgets\MedicalEmergencyWidget::class,
            \App\Filament\Widgets\MissingPersonsWidget::class,
            \App\Filament\Widgets\NotificationCenter::class,
            \App\Filament\Widgets\RecentActivitiesWidget::class,
        ];
    }
}
