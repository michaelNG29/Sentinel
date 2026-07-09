<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\IncidentCategory;
use App\Models\IncidentType;
use App\Models\Report;
use App\Services\LocationResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function create()
    {
        return view('citizen.report', [
            'categories' => $this->categories(),
            'incidentTypes' => $this->incidentTypes(),
        ]);
    }

    public function store(Request $request, LocationResolver $locations)
    {
        if (! Schema::hasTable('reports')) {
            return redirect()->back()->with('error', 'Le stockage des signalements est actuellement indisponible.');
        }

        $missingColumns = $this->missingReportColumns(['title', 'description', 'category', 'priority', 'status']);

        if ($missingColumns !== []) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'La table des rapports doit etre mise a jour avant de recevoir des signalements.');
        }

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'category_id' => ['nullable', 'integer'],
            'incident_type_id' => ['nullable', 'integer'],
            'location_id' => ['nullable', 'integer'],
        ];

        if (Schema::hasTable('incident_categories')) {
            $rules['category_id'][] = Rule::exists('incident_categories', 'id');
        }

        if (Schema::hasTable('incident_types')) {
            $rules['incident_type_id'][] = Rule::exists('incident_types', 'id');
        }

        if (Schema::hasTable('locations')) {
            $rules['location_id'][] = Rule::exists('locations', 'id');
        }

        $validated = $request->validate($rules);
        $location = $locations->resolve([
            'location_id' => $validated['location_id'] ?? null,
            'location_address' => $validated['address'],
            'location_latitude' => $validated['latitude'] ?? null,
            'location_longitude' => $validated['longitude'] ?? null,
        ], required: true);

        $category = $this->categoryName($validated['category_id'] ?? null);
        $incidentType = $this->incidentTypeName($validated['incident_type_id'] ?? null);
        $address = trim((string) ($validated['address'] ?? ''));
        $description = trim($validated['description']);

        if ($incidentType !== null) {
            $description .= "\n\nType d'incident : {$incidentType}";
        }

        if ($address !== '') {
            $description .= "\n\nLieu precise par le citoyen : {$address}";
        }

        $payload = [
            'title' => $validated['title'],
            'description' => $description,
            'category' => $category,
            'priority' => $validated['priority'],
            'status' => 'pending',
        ];

        if (Schema::hasColumn('reports', 'reporter_id')) {
            $payload['reporter_id'] = auth()->id();
        }

        if (Schema::hasColumn('reports', 'location_id')) {
            $payload['location_id'] = $location?->getKey();
        }

        Report::create($payload);

        return redirect()
            ->back()
            ->with('status', 'Signalement envoye avec succes. Il est transmis automatiquement a l autorite concernee la plus proche.');
    }

    private function categories(): Collection
    {
        if (! Schema::hasTable('incident_categories')) {
            return new Collection();
        }

        $query = IncidentCategory::query();

        if (Schema::hasColumn('incident_categories', 'is_active')) {
            $query->where('is_active', true);
        }

        return $query->orderBy('name')->get();
    }

    private function incidentTypes(): Collection
    {
        if (! Schema::hasTable('incident_types')) {
            return new Collection();
        }

        $query = IncidentType::query();

        if (Schema::hasTable('incident_categories')) {
            $query->with('category');
        }

        return $query->orderBy('name')->get();
    }

    private function categoryName(?int $categoryId): string
    {
        if ($categoryId === null || ! Schema::hasTable('incident_categories')) {
            return 'Autre';
        }

        return IncidentCategory::query()->find($categoryId)?->name ?? 'Autre';
    }

    private function incidentTypeName(?int $incidentTypeId): ?string
    {
        if ($incidentTypeId === null || ! Schema::hasTable('incident_types')) {
            return null;
        }

        return IncidentType::query()->find($incidentTypeId)?->name;
    }

    private function missingReportColumns(array $columns): array
    {
        return array_values(array_filter($columns, fn (string $column): bool => ! Schema::hasColumn('reports', $column)));
    }
}
