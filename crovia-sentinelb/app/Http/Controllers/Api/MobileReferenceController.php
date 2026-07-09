<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IncidentCategory;
use App\Models\IncidentType;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;

class MobileReferenceController extends Controller
{
    public function incidentTaxonomy(): JsonResponse
    {
        $categories = collect();
        $types = collect();

        if (Schema::hasTable('incident_categories')) {
            $categoryQuery = IncidentCategory::query();

            if (Schema::hasColumn('incident_categories', 'is_active')) {
                $categoryQuery->where('is_active', true);
            }

            $categories = $categoryQuery
                ->orderBy('name')
                ->get(['id', 'name', 'description']);
        }

        if (Schema::hasTable('incident_types')) {
            $types = IncidentType::query()
                ->with('category:id,name')
                ->orderBy('name')
                ->get(['id', 'incident_category_id', 'name', 'description']);
        }

        return response()->json([
            'categories' => $categories,
            'types' => $types,
        ]);
    }
}
