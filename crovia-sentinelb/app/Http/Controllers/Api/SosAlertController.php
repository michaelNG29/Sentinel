<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSosRequest;
use App\Models\SosAlert;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class SosAlertController extends Controller
{
    public function index()
    {
        return JsonResource::collection(
            SosAlert::with('user')->latest()->paginate(20)
        );
    }

    public function store(StoreSosRequest $request): JsonResource
    {
        $alert = SosAlert::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
            'status' => $request->validated('status', 'pending'),
        ]);

        return JsonResource::make($alert->load($this->alertRelations()));
    }

    public function show(SosAlert $sosAlert): JsonResource
    {
        return JsonResource::make($sosAlert->load($this->alertRelations()));
    }

    public function update(Request $request, SosAlert $sosAlert): JsonResource
    {
        $data = $request->validate([
            'latitude' => ['sometimes', 'numeric', 'between:-90,90'],
            'longitude' => ['sometimes', 'numeric', 'between:-180,180'],
            'emergency_type' => ['sometimes', Rule::in(['medical', 'fire', 'crime', 'accident', 'other'])],
            'status' => ['sometimes', Rule::in(['pending', 'handled', 'closed'])],
        ]);

        $sosAlert->update($data);

        return JsonResource::make($sosAlert->refresh()->load($this->alertRelations()));
    }

    public function destroy(SosAlert $sosAlert): Response
    {
        $sosAlert->delete();

        return response()->noContent();
    }

    private function alertRelations(): array
    {
        $relations = [];

        if (Schema::hasTable('users') && Schema::hasColumn('sos_alerts', 'user_id')) {
            $relations[] = 'user';
        }

        if (Schema::hasTable('agencies') && Schema::hasColumn('sos_alerts', 'agency_id')) {
            $relations[] = 'agency';
        }

        return $relations;
    }
}
