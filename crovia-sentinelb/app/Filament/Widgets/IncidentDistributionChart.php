<?php

namespace App\Filament\Widgets;

use App\Models\Incident;
use App\Models\IncidentType;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class IncidentDistributionChart extends ChartWidget
{
    protected int|string|array $columnSpan = '1';
    protected ?string $heading =
        'Répartition des incidents';

    protected function getData(): array
    {
        $data = Incident::query()
            ->selectRaw('incident_type_id, COUNT(*) as total', [])
            ->groupBy('incident_type_id')
            ->with('type')
            ->get();

        return [

            'datasets' => [
                [
                    'data' => $data
                        ->pluck('total')
                        ->toArray(),
                ],
            ],

            'labels' => $data
                ->pluck('type.name')
                ->toArray(),
        ];
    }

    public static function canView(): bool
    {
        return Auth::user()?->hasRole([
            'super_admin',
            'national_admin',
            'regional_admin',
        ]) ?? false;
    }

    protected function getType(): string
    {
        return 'pie';
    }
}