<?php

namespace App\Filament\Widgets;

use App\Models\Agency;
use App\Models\Dispatch;
use App\Models\Incident;
use App\Models\MissingPerson;
use App\Models\Responder;
use App\Models\SosAlert;use Illuminate\Support\Facades\Auth;
use Filament\Widgets\ChartWidget;

class StatsOverview extends ChartWidget
{
    protected int|string|array $columnSpan = 3;
    protected ?string $heading = 'Vue Globale Crovia Sentinel';

    public static function canView(): bool
    {
        return Auth::user()?->hasRole([
            'super_admin',
            'national_admin',
            'regional_admin',
        ]) ?? false;
    }

    protected function getData(): array
    {
        return [
            'datasets' =>[
            [
                    'label' => 'Total',
                    'data' => [
                        Incident::count('*'),
                        SosAlert::count('*'),
                        MissingPerson::count('*'),
                        Agency::count('*'),
                        Responder::count('*'),
                        Dispatch::count('*'),
                    ],
                ],
            ],

            'labels' => [
                'Incidents',
                'SOS',
                'Disparitions',
                'Agences',
                'Intervenants',
                'Dispatch',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
