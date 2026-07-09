<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Ambulance;
use App\Models\Hospital;
use App\Models\Incident;
use App\Models\Report;
use App\Models\RiskZone;
use App\Models\SosAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class MapController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $data = $this->mapData($search);

        return view('citizen.map', [
            'search' => $search,
            ...$data,
        ]);
    }

    public function markers(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        return response()->json([
            'markers' => $this->mapData($search)['mapMarkers'],
        ]);
    }

    private function mapData(string $search): array
    {
        $incidents = $this->incidents($search);
        $reports = $this->reports($search);
        $sosAlerts = $this->sosAlerts($search);
        $riskZones = $this->riskZones($search);
        $agencies = $this->agencies($search);
        $hospitals = $this->hospitals($search);
        $ambulances = $this->ambulances($search);

        return [
            'incidents' => $incidents,
            'reports' => $reports,
            'sosAlerts' => $sosAlerts,
            'riskZones' => $riskZones,
            'agencies' => $agencies,
            'hospitals' => $hospitals,
            'ambulances' => $ambulances,
            'mapMarkers' => $this->buildMapMarkers($incidents, $reports, $sosAlerts, $riskZones, $agencies, $hospitals, $ambulances),
        ];
    }

    private function incidents(string $search): Collection
    {
        if (! Schema::hasTable('incidents')) {
            return collect();
        }

        $query = Incident::query()->with($this->incidentRelations());

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");

                if (Schema::hasTable('incident_categories')) {
                    $query->orWhereHas('category', function ($query) use ($search): void {
                        $query->where('name', 'like', "%{$search}%");
                    });
                }

                if (Schema::hasTable('incident_types')) {
                    $query->orWhereHas('type', function ($query) use ($search): void {
                        $query->where('name', 'like', "%{$search}%");
                    });
                }

                if (Schema::hasTable('locations')) {
                    $query->orWhereHas('location', function ($query) use ($search): void {
                        $query->where('address', 'like', "%{$search}%");
                    });
                }
            });
        }

        if (Schema::hasColumn('incidents', 'reported_at')) {
            $query->orderByDesc('reported_at');
        } else {
            $query->latest();
        }

        return $query->get();
    }

    private function riskZones(string $search): Collection
    {
        if (! Schema::hasTable('risk_zones')) {
            return collect();
        }

        $query = RiskZone::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('risk_zones', 'location_id')) {
            $query->with('location');
        }

        if (Schema::hasColumn('risk_zones', 'active')) {
            $query->where('active', true);
        }

        if ($search !== '' && ($this->hasAnyColumn('risk_zones', ['name', 'risk_type', 'description'])
            || (Schema::hasTable('locations') && Schema::hasColumn('risk_zones', 'location_id')))) {
            $query->where(function ($query) use ($search): void {
                $hasSearch = $this->whereLikeColumns($query, 'risk_zones', ['name', 'risk_type', 'description'], $search);

                if (Schema::hasTable('locations') && Schema::hasColumn('risk_zones', 'location_id')) {
                    $query->{$hasSearch ? 'orWhereHas' : 'whereHas'}('location', function ($query) use ($search): void {
                        $query->where('address', 'like', "%{$search}%");
                    });
                }
            });
        }

        return $query->latest()->take(20)->get();
    }

    private function reports(string $search): Collection
    {
        if (! Schema::hasTable('reports')) {
            return collect();
        }

        $query = Report::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('reports', 'location_id')) {
            $query->with('location');
        }

        if (Schema::hasTable('agencies') && Schema::hasColumn('reports', 'agency_id')) {
            $query->with('agency');
        }

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                if (Schema::hasColumn('reports', 'title')) {
                    $query->where('title', 'like', "%{$search}%");
                }

                if (Schema::hasColumn('reports', 'description')) {
                    $query->orWhere('description', 'like', "%{$search}%");
                }

                if (Schema::hasColumn('reports', 'category')) {
                    $query->orWhere('category', 'like', "%{$search}%");
                }

                if (Schema::hasTable('locations') && Schema::hasColumn('reports', 'location_id')) {
                    $query->orWhereHas('location', function ($query) use ($search): void {
                        $query->where('address', 'like', "%{$search}%");
                    });
                }
            });
        }

        return $query->latest()->get();
    }

    private function sosAlerts(string $search): Collection
    {
        if (! Schema::hasTable('sos_alerts')) {
            return collect();
        }

        $query = SosAlert::query();

        if (Schema::hasTable('users')) {
            $query->with('user');
        }

        if (Schema::hasTable('agencies') && Schema::hasColumn('sos_alerts', 'agency_id')) {
            $query->with('agency');
        }

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('emergency_type', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");

                if (Schema::hasTable('users')) {
                    $query->orWhereHas('user', function ($query) use ($search): void {
                        $query->where('email', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
                }
            });
        }

        return $query->latest()->get();
    }

    private function agencies(string $search): Collection
    {
        if (! Schema::hasTable('agencies')) {
            return collect();
        }

        $query = Agency::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('agencies', 'location_id')) {
            $query->with('location');
        }

        if (Schema::hasColumn('agencies', 'status')) {
            $query->where('status', 'active');
        }

        if ($search !== '' && ($this->hasAnyColumn('agencies', ['name', 'type', 'code'])
            || (Schema::hasTable('locations') && Schema::hasColumn('agencies', 'location_id')))) {
            $query->where(function ($query) use ($search): void {
                $hasSearch = $this->whereLikeColumns($query, 'agencies', ['name', 'type', 'code'], $search);

                if (Schema::hasTable('locations') && Schema::hasColumn('agencies', 'location_id')) {
                    $query->{$hasSearch ? 'orWhereHas' : 'whereHas'}('location', function ($query) use ($search): void {
                        $query->where('address', 'like', "%{$search}%");
                    });
                }
            });
        }

        return $query->latest()->take(20)->get();
    }

    private function hospitals(string $search): Collection
    {
        if (! Schema::hasTable('hospitals')) {
            return collect();
        }

        $query = Hospital::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('hospitals', 'location_id')) {
            $query->with('location');
        }

        if (Schema::hasColumn('hospitals', 'status')) {
            $query->where('status', 'active');
        }

        if ($search !== '' && ($this->hasAnyColumn('hospitals', ['name', 'type'])
            || (Schema::hasTable('locations') && Schema::hasColumn('hospitals', 'location_id')))) {
            $query->where(function ($query) use ($search): void {
                $hasSearch = $this->whereLikeColumns($query, 'hospitals', ['name', 'type'], $search);

                if (Schema::hasTable('locations') && Schema::hasColumn('hospitals', 'location_id')) {
                    $query->{$hasSearch ? 'orWhereHas' : 'whereHas'}('location', function ($query) use ($search): void {
                        $query->where('address', 'like', "%{$search}%");
                    });
                }
            });
        }

        return $query->latest()->take(20)->get();
    }

    private function ambulances(string $search): Collection
    {
        if (! Schema::hasTable('ambulances')) {
            return collect();
        }

        $query = Ambulance::query();

        if (Schema::hasTable('agencies') && Schema::hasColumn('ambulances', 'agency_id')) {
            $query->with('agency');
        }

        if ($search !== '' && ($this->hasAnyColumn('ambulances', ['registration_number', 'model', 'status'])
            || (Schema::hasTable('agencies') && Schema::hasColumn('ambulances', 'agency_id')))) {
            $query->where(function ($query) use ($search): void {
                $hasSearch = $this->whereLikeColumns($query, 'ambulances', ['registration_number', 'model', 'status'], $search);

                if (Schema::hasTable('agencies') && Schema::hasColumn('ambulances', 'agency_id')) {
                    $query->{$hasSearch ? 'orWhereHas' : 'whereHas'}('agency', function ($query) use ($search): void {
                        $query->where('name', 'like', "%{$search}%");
                    });
                }
            });
        }

        return $query->latest()->take(20)->get();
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

    private function buildMapMarkers(
        Collection $incidents,
        Collection $reports,
        Collection $sosAlerts,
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
            ->merge($sosAlerts->map(function (SosAlert $alert): ?array {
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
                    'subtitle' => $zone->risk_type,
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

    private function whereLikeColumns($query, string $table, array $columns, string $search): bool
    {
        $hasSearch = false;

        foreach ($columns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                continue;
            }

            $query->{$hasSearch ? 'orWhere' : 'where'}($column, 'like', "%{$search}%");
            $hasSearch = true;
        }

        return $hasSearch;
    }

    private function hasAnyColumn(string $table, array $columns): bool
    {
        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) {
                return true;
            }
        }

        return false;
    }
}
