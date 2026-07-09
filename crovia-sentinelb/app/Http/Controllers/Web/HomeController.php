<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Ambulance;
use App\Models\Hospital;
use App\Models\Incident;
use App\Models\MissingPersonReport;
use App\Models\Report;
use App\Models\RiskZone;
use App\Models\SosAlert;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $incidents = $this->latestIncidents(6);
        $riskZones = $this->latestRiskZones(5);
        $agencies = $this->latestAgencies(5);
        $hospitals = $this->latestHospitals(4);
        $ambulances = $this->latestAmbulances(4);
        $alerts = $this->latestAlerts(4);
        $reports = $this->latestReports(6);
        $missingPersons = $this->latestMissingPersons(4);

        $incidentCount = $this->countTable('incidents');
        $activeIncidentCount = $this->countIncidentsWhere(function ($query): void {
            $query->whereNotIn('status', ['resolved', 'rejected']);
        });
        $resolvedCount = $this->countIncidentsWhere(function ($query): void {
            $query->where('status', 'resolved');
        });
        $activeAlertCount = $this->countAlertsWhere(function ($query): void {
            $query->where('status', 'pending');
        });
        $availableAmbulanceCount = $this->countAmbulancesWhere(function ($query): void {
            $query->where('status', 'available');
        });
        $riskZoneCount = $this->countRiskZonesWhere(function ($query): void {
            $query->where('active', true);
        });

        $resolvedRate = $incidentCount > 0 ? (int) round(($resolvedCount / $incidentCount) * 100) : 0;
        $latestReport = Schema::hasTable('reports') ? Report::query()->latest()->first() : null;

        return view('citizen.home', [
            'incidents' => $incidents,
            'alerts' => $alerts,
            'reports' => $reports,
            'riskZones' => $riskZones,
            'agencies' => $this->countTable('agencies'),
            'agencyList' => $agencies,
            'hospitals' => $hospitals,
            'ambulances' => $ambulances,
            'missingPersons' => $missingPersons,
            'incidentCount' => $activeIncidentCount,
            'resolvedCount' => $resolvedCount,
            'reportCount' => $this->countTable('reports'),
            'activeAlertCount' => $activeAlertCount,
            'availableAmbulanceCount' => $availableAmbulanceCount,
            'riskZoneCount' => $riskZoneCount,
            'hospitalCount' => $this->countTable('hospitals'),
            'resolvedRate' => $resolvedRate,
            'latestReport' => $latestReport,
            'heroMetrics' => [
                ['value' => $activeIncidentCount, 'label' => 'Incidents actifs'],
                ['value' => $activeAlertCount, 'label' => 'Alertes SOS'],
                ['value' => $resolvedRate . '%', 'label' => 'Resolution'],
            ],
            'heroHighlights' => [
                ['label' => 'Agences connectees', 'value' => $this->countTable('agencies')],
                ['label' => 'Ambulances disponibles', 'value' => $availableAmbulanceCount],
                ['label' => 'Zones a risque suivies', 'value' => $riskZoneCount],
            ],
            'mapMarkers' => $this->buildMapMarkers($incidents, $reports, $alerts, $riskZones, $agencies, $hospitals, $ambulances),
        ]);
    }

    private function latestIncidents(int $limit): Collection
    {
        if (! Schema::hasTable('incidents')) {
            return new Collection();
        }

        $query = Incident::query()->with($this->incidentRelations());

        $this->orderLatest($query, 'incidents', 'reported_at');

        return $query->take($limit)->get();
    }

    private function latestRiskZones(int $limit): Collection
    {
        if (! Schema::hasTable('risk_zones')) {
            return new Collection();
        }

        $query = RiskZone::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('risk_zones', 'location_id')) {
            $query->with('location');
        }

        if (Schema::hasColumn('risk_zones', 'active')) {
            $query->where('active', true);
        }

        return $query->latest()->take($limit)->get();
    }

    private function latestAgencies(int $limit): Collection
    {
        if (! Schema::hasTable('agencies')) {
            return new Collection();
        }

        $query = Agency::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('agencies', 'location_id')) {
            $query->with('location');
        }

        if (Schema::hasColumn('agencies', 'status')) {
            $query->where('status', 'active');
        }

        return $query->latest()->take($limit)->get();
    }

    private function latestHospitals(int $limit): Collection
    {
        if (! Schema::hasTable('hospitals')) {
            return new Collection();
        }

        $query = Hospital::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('hospitals', 'location_id')) {
            $query->with('location');
        }

        if (Schema::hasColumn('hospitals', 'status')) {
            $query->where('status', 'active');
        }

        return $query->latest()->take($limit)->get();
    }

    private function latestAmbulances(int $limit): Collection
    {
        if (! Schema::hasTable('ambulances')) {
            return new Collection();
        }

        $query = Ambulance::query();

        if (Schema::hasTable('agencies') && Schema::hasColumn('ambulances', 'agency_id')) {
            $query->with('agency');
        }

        if (Schema::hasColumn('ambulances', 'status')) {
            $query->where('status', 'available');
        }

        return $query->latest()->take($limit)->get();
    }

    private function latestAlerts(int $limit): Collection
    {
        if (! Schema::hasTable('sos_alerts')) {
            return new Collection();
        }

        $query = SosAlert::query();

        if (Schema::hasTable('users')) {
            $query->with('user');
        }

        if (Schema::hasTable('agencies') && Schema::hasColumn('sos_alerts', 'agency_id')) {
            $query->with('agency');
        }

        return $query->latest()->take($limit)->get();
    }

    private function latestReports(int $limit): Collection
    {
        if (! Schema::hasTable('reports')) {
            return new Collection();
        }

        $query = Report::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('reports', 'location_id')) {
            $query->with('location');
        }

        if (Schema::hasTable('agencies') && Schema::hasColumn('reports', 'agency_id')) {
            $query->with('agency');
        }

        return $query->latest()->take($limit)->get();
    }

    private function latestMissingPersons(int $limit): Collection
    {
        if (! Schema::hasTable('missing_person_reports')) {
            return new Collection();
        }

        return MissingPersonReport::query()->latest()->take($limit)->get();
    }

    private function incidentRelations(): array
    {
        $relations = [];

        if (Schema::hasTable('locations')) {
            $relations[] = 'location';
        }

        if (Schema::hasTable('incident_categories')) {
            $relations[] = 'category';
        }

        if (Schema::hasTable('incident_types')) {
            $relations[] = 'type';
        }

        if (Schema::hasTable('dispatches') && Schema::hasTable('agencies')) {
            $relations[] = 'dispatches.agency';
        }

        return $relations;
    }

    private function countTable(string $table): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        return (int) app('db')->table($table)->count();
    }

    private function countIncidentsWhere(callable $callback): int
    {
        if (! Schema::hasTable('incidents') || ! Schema::hasColumn('incidents', 'status')) {
            return 0;
        }

        $query = Incident::query();
        $callback($query);

        return (int) $query->count();
    }

    private function countAlertsWhere(callable $callback): int
    {
        if (! Schema::hasTable('sos_alerts') || ! Schema::hasColumn('sos_alerts', 'status')) {
            return 0;
        }

        $query = SosAlert::query();
        $callback($query);

        return (int) $query->count();
    }

    private function countAmbulancesWhere(callable $callback): int
    {
        if (! Schema::hasTable('ambulances') || ! Schema::hasColumn('ambulances', 'status')) {
            return 0;
        }

        $query = Ambulance::query();
        $callback($query);

        return (int) $query->count();
    }

    private function countRiskZonesWhere(callable $callback): int
    {
        if (! Schema::hasTable('risk_zones') || ! Schema::hasColumn('risk_zones', 'active')) {
            return 0;
        }

        $query = RiskZone::query();
        $callback($query);

        return (int) $query->count();
    }

    private function orderLatest($query, string $table, string $preferredColumn): void
    {
        if (Schema::hasColumn($table, $preferredColumn)) {
            $query->orderByDesc($preferredColumn);

            return;
        }

        $query->latest();
    }

    private function buildMapMarkers(
        Collection $incidents,
        Collection $reports,
        Collection $alerts,
        Collection $riskZones,
        Collection $agencies,
        Collection $hospitals,
        Collection $ambulances,
    ): array {
        return collect()
            ->merge($incidents->map(function (Incident $incident): ?array {
                $location = $incident->relationLoaded('location') ? $incident->location : null;
                $category = $incident->relationLoaded('category') ? $incident->category : null;
                $latitude = $location?->latitude ?? $incident->latitude;
                $longitude = $location?->longitude ?? $incident->longitude;

                if (! $latitude || ! $longitude) {
                    return null;
                }

                return [
                    'type' => 'incident',
                    'title' => $incident->title,
                    'subtitle' => $category?->name ?? $incident->status,
                    'latitude' => (float) $latitude,
                    'longitude' => (float) $longitude,
                    'status' => $incident->status,
                ];
            }))
            ->merge($reports->map(function (Report $report): ?array {
                $location = $report->relationLoaded('location') ? $report->location : null;
                $agency = $report->relationLoaded('agency') ? $report->agency : null;

                if (! $location?->latitude || ! $location?->longitude) {
                    return null;
                }

                return [
                    'type' => 'report',
                    'title' => $report->title ?? 'Signalement citoyen',
                    'subtitle' => $agency?->name ?? $report->category ?? $report->status,
                    'latitude' => (float) $location->latitude,
                    'longitude' => (float) $location->longitude,
                    'status' => $report->status,
                ];
            }))
            ->merge($alerts->map(function (SosAlert $alert): ?array {
                $agency = $alert->relationLoaded('agency') ? $alert->agency : null;

                return $this->coordinateMarker(
                    $alert->latitude,
                    $alert->longitude,
                    'sos',
                    'SOS ' . \Illuminate\Support\Str::headline((string) $alert->emergency_type),
                    $agency?->name ?? $alert->status,
                    $alert->status,
                );
            }))
            ->merge($riskZones->map(function (RiskZone $zone): ?array {
                $location = $zone->relationLoaded('location') ? $zone->location : null;

                if (! $location?->latitude || ! $location?->longitude) {
                    return null;
                }

                return [
                    'type' => 'risk-zone',
                    'title' => $zone->name,
                    'subtitle' => $zone->level,
                    'latitude' => (float) $location->latitude,
                    'longitude' => (float) $location->longitude,
                    'status' => $zone->level,
                ];
            }))
            ->merge($agencies->map(function (Agency $agency): ?array {
                [$latitude, $longitude] = $this->coordinatesFor($agency, 'agencies');

                return $this->coordinateMarker(
                    $latitude,
                    $longitude,
                    'agency',
                    $this->columnValue($agency, 'agencies', 'name', 'Agence'),
                    $this->columnValue($agency, 'agencies', 'type'),
                    $this->columnValue($agency, 'agencies', 'status'),
                );
            }))
            ->merge($hospitals->map(function (Hospital $hospital): ?array {
                [$latitude, $longitude] = $this->coordinatesFor($hospital, 'hospitals');

                return $this->coordinateMarker(
                    $latitude,
                    $longitude,
                    'hospital',
                    $this->columnValue($hospital, 'hospitals', 'name', 'Hopital'),
                    $this->columnValue($hospital, 'hospitals', 'type'),
                    $this->columnValue($hospital, 'hospitals', 'status'),
                );
            }))
            ->merge($ambulances->map(function (Ambulance $ambulance): ?array {
                $agency = $ambulance->relationLoaded('agency') ? $ambulance->agency : null;
                [$latitude, $longitude] = $this->coordinatesFor($ambulance, 'ambulances');

                return $this->coordinateMarker(
                    $latitude,
                    $longitude,
                    'ambulance',
                    $this->columnValue($ambulance, 'ambulances', 'registration_number', 'Ambulance'),
                    $agency?->name ?? $this->columnValue($ambulance, 'ambulances', 'model'),
                    $this->columnValue($ambulance, 'ambulances', 'status'),
                );
            }))
            ->filter()
            ->values()
            ->all();
    }

    private function coordinateMarker($latitude, $longitude, string $type, ?string $title, ?string $subtitle, ?string $status): ?array
    {
        if (! $latitude || ! $longitude) {
            return null;
        }

        return [
            'type' => $type,
            'title' => $title ?: ucfirst(str_replace('-', ' ', $type)),
            'subtitle' => $subtitle,
            'latitude' => (float) $latitude,
            'longitude' => (float) $longitude,
            'status' => $status,
        ];
    }

    private function coordinatesFor($model, string $table): array
    {
        $latitude = Schema::hasColumn($table, 'latitude') ? $model->getAttribute('latitude') : null;
        $longitude = Schema::hasColumn($table, 'longitude') ? $model->getAttribute('longitude') : null;

        if ((! $latitude || ! $longitude) && $model->relationLoaded('location')) {
            $latitude = $model->location?->latitude;
            $longitude = $model->location?->longitude;
        }

        return [$latitude, $longitude];
    }

    private function columnValue($model, string $table, string $column, ?string $fallback = null): ?string
    {
        if (! Schema::hasColumn($table, $column)) {
            return $fallback;
        }

        $value = $model->getAttribute($column);

        return filled($value) ? (string) $value : $fallback;
    }
}
