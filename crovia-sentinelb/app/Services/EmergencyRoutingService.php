<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\Dispatch;
use App\Models\Incident;
use App\Models\NotificationLog;
use App\Models\Report;
use App\Models\SosAlert;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EmergencyRoutingService
{
    public function routeIncident(Incident $incident): ?Agency
    {
        [$latitude, $longitude] = $this->incidentCoordinates($incident);
        $agency = $this->nearestAgency($latitude, $longitude, $this->agencyTypesForIncident($incident));

        if ($agency) {
            $this->assignModelToAgency($incident, 'incidents', $agency);
            $this->createDispatch($incident, $agency);
        }

        $this->logNotification(
            title: 'Nouvel incident',
            message: $this->messageFor('Incident', $incident->title ?? 'Incident signale', $agency),
            agency: $agency,
            source: $incident,
        );

        return $agency;
    }

    public function routeSos(SosAlert $alert): ?Agency
    {
        $agency = $this->nearestAgency(
            $alert->latitude,
            $alert->longitude,
            $this->agencyTypesForEmergency($alert->emergency_type),
        );

        if ($agency) {
            $this->assignModelToAgency($alert, 'sos_alerts', $agency);
        }

        $this->logNotification(
            title: 'Nouvelle alerte SOS',
            message: $this->messageFor('SOS ' . Str::headline((string) $alert->emergency_type), 'Alerte citoyenne recue', $agency),
            agency: $agency,
            source: $alert,
        );

        return $agency;
    }

    public function routeReport(Report $report): ?Agency
    {
        [$latitude, $longitude] = $this->reportCoordinates($report);
        $agency = $this->nearestAgency($latitude, $longitude, $this->agencyTypesForReport($report));

        if ($agency) {
            $this->assignModelToAgency($report, 'reports', $agency);
        }

        $this->logNotification(
            title: 'Nouveau signalement citoyen',
            message: $this->messageFor('Signalement', $report->title ?? 'Signalement citoyen', $agency),
            agency: $agency,
            source: $report,
        );

        return $agency;
    }

    public function unreadNotificationCount(): int
    {
        if (! Schema::hasTable('notification_logs')) {
            return 0;
        }

        $query = NotificationLog::query();

        if (Schema::hasColumn('notification_logs', 'is_read')) {
            $query->where('is_read', false);
        }

        return (int) $query->count();
    }

    private function nearestAgency($latitude, $longitude, array $preferredTypes): ?Agency
    {
        if (! Schema::hasTable('agencies')) {
            return null;
        }

        $baseQuery = Agency::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('agencies', 'location_id')) {
            $baseQuery->with('location');
        }

        if (Schema::hasColumn('agencies', 'status')) {
            $baseQuery->where('status', 'active');
        }

        $preferred = (clone $baseQuery);

        if ($preferredTypes !== [] && Schema::hasColumn('agencies', 'type')) {
            $preferred->whereIn('type', $preferredTypes);
        }

        return $this->nearestFrom($preferred->get(), $latitude, $longitude)
            ?? $this->nearestFrom($baseQuery->get(), $latitude, $longitude);
    }

    private function nearestFrom(Collection $agencies, $latitude, $longitude): ?Agency
    {
        if ($agencies->isEmpty()) {
            return null;
        }

        if (! is_numeric($latitude) || ! is_numeric($longitude)) {
            return $agencies->first();
        }

        $withCoordinates = $agencies
            ->map(fn (Agency $agency): array => [
                'agency' => $agency,
                'coordinates' => $this->agencyCoordinates($agency),
            ])
            ->filter(fn (array $item): bool => is_numeric($item['coordinates'][0]) && is_numeric($item['coordinates'][1]));

        if ($withCoordinates->isEmpty()) {
            return $agencies->first();
        }

        return $withCoordinates
            ->sortBy(fn (array $item): float => $this->distanceInKilometers(
                (float) $latitude,
                (float) $longitude,
                (float) $item['coordinates'][0],
                (float) $item['coordinates'][1],
            ))
            ->pluck('agency')
            ->first();
    }

    private function agencyCoordinates(Agency $agency): array
    {
        $latitude = Schema::hasColumn('agencies', 'latitude') ? $agency->getAttribute('latitude') : null;
        $longitude = Schema::hasColumn('agencies', 'longitude') ? $agency->getAttribute('longitude') : null;

        if ((! is_numeric($latitude) || ! is_numeric($longitude))
            && Schema::hasTable('locations')
            && Schema::hasColumn('agencies', 'location_id')) {
            $agency->loadMissing('location');
            $latitude = $agency->location?->latitude;
            $longitude = $agency->location?->longitude;
        }

        return [$latitude, $longitude];
    }

    private function createDispatch(Incident $incident, Agency $agency): void
    {
        if (! Schema::hasTable('dispatches')
            || ! Schema::hasColumn('dispatches', 'incident_id')
            || ! Schema::hasColumn('dispatches', 'agency_id')) {
            return;
        }

        $exists = Dispatch::query()
            ->where('incident_id', $incident->getKey())
            ->where('agency_id', $agency->getKey())
            ->when(Schema::hasColumn('dispatches', 'status'), function ($query): void {
                $query->whereIn('status', ['assigned', 'accepted', 'in_progress']);
            })
            ->exists();

        if ($exists) {
            return;
        }

        $payload = [
            'incident_id' => $incident->getKey(),
            'agency_id' => $agency->getKey(),
        ];

        if (Schema::hasColumn('dispatches', 'status')) {
            $payload['status'] = 'assigned';
        }

        if (Schema::hasColumn('dispatches', 'assigned_at')) {
            $payload['assigned_at'] = now();
        }

        if (Schema::hasColumn('dispatches', 'notes')) {
            $payload['notes'] = 'Affectation automatique vers l autorite la plus proche.';
        }

        Dispatch::query()->create($payload);
    }

    private function assignModelToAgency(Model $model, string $table, Agency $agency): void
    {
        if (! Schema::hasColumn($table, 'agency_id')) {
            return;
        }

        $model->forceFill(['agency_id' => $agency->getKey()])->saveQuietly();
    }

    private function logNotification(string $title, string $message, ?Agency $agency, Model $source): void
    {
        if (! Schema::hasTable('notification_logs')) {
            return;
        }

        $payload = [];

        foreach ([
            'title' => $title,
            'message' => $message,
            'recipient' => $agency?->name,
            'status' => 'pending',
            'is_read' => false,
            'agency_id' => $agency?->getKey(),
            'source_type' => $source::class,
            'source_id' => $source->getKey(),
            'sent_at' => now(),
        ] as $column => $value) {
            if (Schema::hasColumn('notification_logs', $column)) {
                $payload[$column] = $value;
            }
        }

        NotificationLog::query()->create($payload);
    }

    private function messageFor(string $kind, string $subject, ?Agency $agency): string
    {
        if ($agency) {
            return "{$kind} - {$subject}. Autorite concernee: {$agency->name}.";
        }

        return "{$kind} - {$subject}. Aucune autorite geolocalisee disponible.";
    }

    private function agencyTypesForEmergency(?string $emergencyType): array
    {
        return match ($emergencyType) {
            'medical' => ['hospital', 'civil_protection'],
            'fire' => ['fire_brigade', 'civil_protection'],
            'crime' => ['police', 'gendarmerie'],
            'accident' => ['police', 'fire_brigade', 'hospital', 'civil_protection'],
            default => ['civil_protection', 'municipality', 'police'],
        };
    }

    private function agencyTypesForReport(Report $report): array
    {
        $text = Str::lower(trim(($report->category ?? '') . ' ' . ($report->title ?? '') . ' ' . ($report->description ?? '')));

        return $this->agencyTypesFromText($text);
    }

    private function agencyTypesForIncident(Incident $incident): array
    {
        $type = $incident->relationLoaded('type') ? $incident->type?->name : null;
        $category = $incident->relationLoaded('category') ? $incident->category?->name : null;
        $text = Str::lower(trim(($category ?? '') . ' ' . ($type ?? '') . ' ' . ($incident->title ?? '') . ' ' . ($incident->description ?? '')));

        return $this->agencyTypesFromText($text);
    }

    private function agencyTypesFromText(string $text): array
    {
        if (Str::contains($text, ['medical', 'medicale', 'sante', 'hopital', 'bless', 'evacuation'])) {
            return $this->agencyTypesForEmergency('medical');
        }

        if (Str::contains($text, ['incendie', 'feu', 'fire', 'brul'])) {
            return $this->agencyTypesForEmergency('fire');
        }

        if (Str::contains($text, ['crime', 'vol', 'agression', 'police', 'attaque', 'vandalisme'])) {
            return $this->agencyTypesForEmergency('crime');
        }

        if (Str::contains($text, ['accident', 'collision', 'circulation', 'route', 'traffic'])) {
            return $this->agencyTypesForEmergency('accident');
        }

        return $this->agencyTypesForEmergency('other');
    }

    private function incidentCoordinates(Incident $incident): array
    {
        if (($incident->latitude && $incident->longitude) || ! Schema::hasTable('locations')) {
            return [$incident->latitude, $incident->longitude];
        }

        $incident->loadMissing('location');

        return [$incident->location?->latitude, $incident->location?->longitude];
    }

    private function reportCoordinates(Report $report): array
    {
        if (! Schema::hasTable('locations')) {
            return [null, null];
        }

        $report->loadMissing('location');

        return [$report->location?->latitude, $report->location?->longitude];
    }

    private function distanceInKilometers(float $fromLat, float $fromLng, float $toLat, float $toLng): float
    {
        $earthRadius = 6371;
        $latDelta = deg2rad($toLat - $fromLat);
        $lngDelta = deg2rad($toLng - $fromLng);
        $a = sin($latDelta / 2) ** 2
            + cos(deg2rad($fromLat)) * cos(deg2rad($toLat)) * sin($lngDelta / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
