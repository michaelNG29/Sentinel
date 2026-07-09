<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class DispatchChart extends ChartWidget
{
    protected static ?int $navigationSort = 2;
    protected int|string|array $columnSpan = 1;
    protected ?string $heading =
        'Interventions mensuelles';

    protected function getData(): array
    {
        return [

            'datasets' => [
                [
                    'label' => 'Interventions',

                    'data' => [
                        250,
                        300,
                        320,
                        280,
                        350,
                        400,
                        430,
                        390,
                        470,
                        510,
                        490,
                        540,
                    ],
                ],
            ],

            'labels' => [
                'Jan',
                'Fév',
                'Mar',
                'Avr',
                'Mai',
                'Juin',
                'Juil',
                'Août',
                'Sep',
                'Oct',
                'Nov',
                'Déc'
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

     public static function canView(): bool
    {
        return Auth::user()?->hasRole([
            'super_admin',
            'national_admin',
            'regional_admin',
        ]) ?? false;
    }
}