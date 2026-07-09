<?php

namespace App\Observers;

use App\Models\SosAlert;
use App\Services\EmergencyRoutingService;

class SosAlertObserver
{
    public function created(SosAlert $sosAlert): void
    {
        app(EmergencyRoutingService::class)->routeSos($sosAlert);
    }
}
