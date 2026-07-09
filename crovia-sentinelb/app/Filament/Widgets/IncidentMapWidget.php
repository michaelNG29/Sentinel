<?php

namespace App\Filament\Widgets;

use App\Models\Incident;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;

class IncidentMapWidget extends Widget
{
    protected  string $view =
        'filament.widgets.incident-map';

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return Auth::user()?->hasRole([
            'super_admin',
            'national_admin',
            'regional_admin',
        ]) ?? false;
    }
    
    public function getIncidents()
    {
     return Incident::query()
            ->select([
                'title',
               'latitude',
                'longitude',
                'severity'
            ])
            ->get();
    }

    public function render(): View
    {
         return view($this->view, [
             'incidents' => Incident::latest('created_at')->take(50)->get(),
        ]);
     }
}