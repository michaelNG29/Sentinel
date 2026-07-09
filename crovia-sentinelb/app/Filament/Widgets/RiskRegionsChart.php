<?php

namespace App\Filament\Widgets;

use App\Models\Incident;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class RiskRegionsChart extends ChartWidget
{
    protected ?string $heading =
        '📍 Régions à Risque';

    protected int|string|array $columnSpan = 1;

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
        $query = Incident::query()
            ->leftJoin('locations', 'incidents.location_id', '=', 'locations.id');

        $groupBy = null;
        $labelColumn = null;

        if (Schema::hasTable('regions') && Schema::hasColumn('locations', 'region_id')) {
            $query->leftJoin('regions', 'locations.region_id', '=', 'regions.id');
            $groupBy = 'regions.name';
            $labelColumn = 'regions.name';
        } elseif (Schema::hasColumn('locations', 'country')) {
            $groupBy = 'locations.country';
            $labelColumn = 'locations.country';
        } elseif (Schema::hasColumn('locations', 'city')) {
            $groupBy = 'locations.city';
            $labelColumn = 'locations.city';
        } elseif (Schema::hasColumn('locations', 'district')) {
            $groupBy = 'locations.district';
            $labelColumn = 'locations.district';
        } else {
            return [
                'datasets' => [[
                    'label' => 'Incidents',
                    'data' => [],
                ]],
                'labels' => [],
            ];
        }

        $regions = $query
            ->selectRaw($labelColumn . ' as region_name, COUNT(incidents.id) as total')
            ->groupBy($groupBy)
            ->orderByDesc('total')
            ->get();

        return [
            'datasets' => [[
                'label' => 'Incidents',
                'data' => $regions->pluck('total')->toArray(),
            ]],
            'labels' => $regions
                ->pluck('region_name')
                ->map(fn ($value) => $value ?: 'Non renseigné')
                ->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}