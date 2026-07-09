<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Filament\Widgets\Widgets;

class SuperAdminDashboard extends Page
{
    protected static ?string $title = 'Centre de Commandement';
    public function getColumns(): int|array
    {
        return [
            'md' => 12,
            'xl' => 12,
        ];
    }
    protected string $view = 'filament.pages.dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\SentinelChart::class,
            \App\Filament\Widgets\LiveSosCounter::class,
        ];
    }

    public function getWidgets(): array{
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
