<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SosAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class SosController extends Controller
{
    public function store(Request $request)
    {
        if (! Schema::hasTable('sos_alerts')) {
            return back()->with('error', 'Le service SOS est momentanement indisponible.');
        }

        $validated = $request->validate([
            'emergency_type' => ['required', Rule::in(['medical', 'fire', 'crime', 'accident', 'other'])],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ], [
            'latitude.required' => 'Activez la position GPS avant de confirmer le SOS.',
            'longitude.required' => 'Activez la position GPS avant de confirmer le SOS.',
        ]);

        $payload = [
            'emergency_type' => $validated['emergency_type'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status' => 'pending',
        ];

        if (Schema::hasColumn('sos_alerts', 'user_id')) {
            $payload['user_id'] = auth()->id();
        }

        SosAlert::query()->create($payload);

        return back()->with('status', 'SOS envoye. L autorite concernee la plus proche est automatiquement alertee.');
    }
}
