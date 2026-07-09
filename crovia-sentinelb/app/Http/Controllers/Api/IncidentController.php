<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIncidentRequest;
use App\Http\Resources\IncidentResource;
use App\Models\Incident;
use App\Services\LocationResolver;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class IncidentController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return IncidentResource::collection(
            Incident::with(['reporter', 'category', 'type', 'location'])
                ->latest()
                ->paginate(20)
        );
    }

    public function store(StoreIncidentRequest $request): IncidentResource
    {
        $data = $request->validated();
        $location = app(LocationResolver::class)->resolve($data, required: true);

        if ($location) {
            $data['location_id'] = $location->getKey();
            $data['latitude'] = $location->latitude;
            $data['longitude'] = $location->longitude;
        }

        $payload = $this->payloadForAvailableIncidentColumns($data);

        if (Schema::hasColumn('incidents', 'reporter_id')) {
            $payload['reporter_id'] = $request->user()->id;
        }

        if (Schema::hasColumn('incidents', 'reported_at')) {
            $payload['reported_at'] = now();
        } elseif (Schema::hasColumn('incidents', 'occurred_at')) {
            $payload['occurred_at'] = now();
        }

        $incident = Incident::create($payload);

        return IncidentResource::make($incident->load($this->incidentRelations()));
    }

    public function show(Incident $incident): IncidentResource
    {
        return IncidentResource::make($incident->load(['reporter', 'category', 'type', 'location', 'media', 'updates']));
    }

    public function update(Request $request, Incident $incident): IncidentResource
    {
        $rules = [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'incident_type_id' => ['sometimes', 'integer', 'exists:incident_types,id'],
            'location_id' => ['sometimes', 'nullable', 'integer', 'exists:locations,id'],
            'address' => ['sometimes', 'nullable', 'string', 'max:255'],
            'location_address' => ['sometimes', 'nullable', 'string', 'max:255'],
            'latitude' => ['sometimes', 'numeric', 'between:-90,90'],
            'longitude' => ['sometimes', 'numeric', 'between:-180,180'],
            'location_latitude' => ['sometimes', 'nullable', 'numeric', 'between:-90,90'],
            'location_longitude' => ['sometimes', 'nullable', 'numeric', 'between:-180,180'],
            'location_country_id' => ['sometimes', 'nullable', 'integer', 'exists:countries,id'],
            'location_region_id' => ['sometimes', 'nullable', 'integer', 'exists:regions,id'],
            'location_city_id' => ['sometimes', 'nullable', 'integer', 'exists:cities,id'],
            'location_district_id' => ['sometimes', 'nullable', 'integer', 'exists:districts,id'],
            'severity' => ['sometimes', Rule::in(['low', 'medium', 'high', 'critical'])],
            'status' => ['sometimes', Rule::in(['pending', 'verified', 'active', 'rejected', 'resolved'])],
            'resolved_at' => ['nullable', 'date'],
        ];

        if (Schema::hasColumn('incidents', 'incident_category_id')) {
            $rules['incident_category_id'] = ['sometimes', 'integer', 'exists:incident_categories,id'];
        }

        $data = $request->validate($rules);
        $location = app(LocationResolver::class)->resolve($data);

        if ($location) {
            $data['location_id'] = $location->getKey();
            $data['latitude'] = $location->latitude;
            $data['longitude'] = $location->longitude;
        }

        $data = $this->payloadForAvailableIncidentColumns($data);

        if (($data['status'] ?? null) === 'resolved' && ! array_key_exists('resolved_at', $data)) {
            $data['resolved_at'] = now();
        }

        $incident->update($data);

        return IncidentResource::make($incident->refresh()->load($this->incidentRelations()));
    }

    public function destroy(Incident $incident): Response
    {
        $incident->delete();

        return response()->noContent();
    }

    private function payloadForAvailableIncidentColumns(array $data): array
    {
        return collect($data)
            ->filter(fn ($value, string $column): bool => Schema::hasColumn('incidents', $column))
            ->all();
    }

    private function incidentRelations(): array
    {
        $relations = [];

        if (Schema::hasTable('users') && Schema::hasColumn('incidents', 'reporter_id')) {
            $relations[] = 'reporter';
        }

        if (Schema::hasTable('incident_categories') && Schema::hasColumn('incidents', 'incident_category_id')) {
            $relations[] = 'category';
        }

        if (Schema::hasTable('incident_types') && Schema::hasColumn('incidents', 'incident_type_id')) {
            $relations[] = 'type';
        }

        if (Schema::hasTable('locations') && Schema::hasColumn('incidents', 'location_id')) {
            $relations[] = 'location';
        }

        if (Schema::hasTable('agencies') && Schema::hasColumn('incidents', 'agency_id')) {
            $relations[] = 'agency';
        }

        return $relations;
    }
}
