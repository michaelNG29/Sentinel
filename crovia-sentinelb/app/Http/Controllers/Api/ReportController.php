<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\IncidentCategory;
use App\Services\LocationResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{
    public function create()
    {
        if (! Schema::hasTable('incident_categories')) {
            return view('citizen.report', [
                'categories' => new Collection(),
            ]);
        }

        $categories = IncidentCategory::query();

        if (Schema::hasColumn('incident_categories', 'is_active')) {
            $categories->where('is_active', true);
        }

        return view('citizen.report', [
            'categories' => $categories->get(),
        ]);
    }

    public function store(Request $request, LocationResolver $locations)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'integer'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        if (! Schema::hasTable('locations') || ! Schema::hasTable('incidents')) {
            return redirect()->back()->with('error', 'Le stockage des signalements est actuellement indisponible.');
        }

        $location = $locations->resolve([
            'location_address' => $request->address,
            'location_latitude' => $request->latitude,
            'location_longitude' => $request->longitude,
        ], required: true);

        Incident::create([
            'title' => $request->title,
            'description' => $request->description,
            'incident_category_id' => $request->category_id,
            'location_id' => $location?->getKey(),
            'latitude' => $location?->latitude,
            'longitude' => $location?->longitude,
            'status' => 'pending',
            'reported_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Signalement envoye avec succes.');
    }
}
