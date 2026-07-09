<?php

namespace App\Observers;

use App\Events\IncidentCreated;
use App\Models\Incident;
use App\Services\EmergencyRoutingService;

class IncidentObserver
{
    public function created(Incident $incident): void
    {
        app(EmergencyRoutingService::class)->routeIncident($incident);

        broadcast(new IncidentCreated($incident));
    }

    public function updated(Incident $incident): void
    {
        //
    }

    public function deleted(Incident $incident): void
    {
        //
    }

    public function restored(Incident $incident): void
    {
        //
    }

    public function forceDeleted(Incident $incident): void
    {
        //
    }
}
