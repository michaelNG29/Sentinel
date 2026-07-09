<?php

namespace App\Filament\Widgets;

use App\Models\Incident;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class IncidentStatusChart extends ChartWidget
{

    protected int|string|array $columnSpan = '1';
    protected ?string $heading =
        'Incidents par statut';
    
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
        $statuses = [
            'pending',
            'verified',
            'assigned',
            'resolved',
            'closed',
        ];

        $data = [];

        foreach ($statuses as $status) {

            $data[] = Incident::query()
                ->where('status', $status)
                ->count();
        }

        return [

            'datasets' => [
                [
                    'data' => $data,
                ]
            ],

            'labels' => [
                'En attente',
                'Vérifié',
                'Assigné',
                'Résolu',
                'Fermé'
            ]
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}