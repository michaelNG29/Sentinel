<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class IncidentsByRegionChart extends Widget
{
    protected string $view = 'filament.widgets.incidents-by-region-chart';

    protected function getData(): array
    {
        return [

            'datasets' => [
                [
                    'label' => 'Incidents',

                    'data' => [120,95,70,50],
                ],
            ],

            'labels' => [
                'Centre',
                'Littoral',
                'Ouest',
                'Nord',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
