<?php

namespace App\Observers;

use App\Models\Report;
use App\Services\EmergencyRoutingService;

class ReportObserver
{
    public function created(Report $report): void
    {
        app(EmergencyRoutingService::class)->routeReport($report);
    }
}
