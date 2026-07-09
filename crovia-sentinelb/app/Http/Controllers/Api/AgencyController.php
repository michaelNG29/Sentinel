<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AgencyResource;
use App\Models\Agency;
use App\Services\LocationResolver;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class AgencyController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return AgencyResource::collection(
            Agency::latest()->paginate(20)
        );
    }

    public function store(Request $request): AgencyResource
    {
        $agency = Agency::create($this->validatedData($request, locations: app(LocationResolver::class)));

        return AgencyResource::make($agency);
    }

    public function show(Agency $agency): AgencyResource
    {
        return AgencyResource::make($agency);
    }

    public function update(Request $request, Agency $agency): AgencyResource
    {
        $agency->update($this->validatedData($request, $agency, app(LocationResolver::class)));

        return AgencyResource::make($agency->refresh());
    }

    public function destroy(Agency $agency): Response
    {
        $agency->delete();

        return response()->noContent();
    }

    private function validatedData(Request $request, ?Agency $agency = null, ?LocationResolver $locations = null): array
    {
        $agencyId = $agency?->id;

        $required = $agency === null ? 'required' : 'sometimes';
        $rules = [
            'name' => [$required, 'string', 'max:255', Rule::unique('agencies', 'name')->ignore($agencyId)],
            'type' => [$required, Rule::in([
                'police',
                'gendarmerie',
                'fire_brigade',
                'hospital',
                'civil_protection',
                'municipality',
                'utility_company',
            ])],
            'phone' => ['nullable', 'string', 'max:50'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'address' => ['nullable', 'string', 'max:255'],
            'location_address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'location_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'location_region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'location_city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'location_district_id' => ['nullable', 'integer', 'exists:districts,id'],
        ];

        if (Schema::hasColumn('agencies', 'code')) {
            $rules['code'] = [$required, 'string', 'max:255', Rule::unique('agencies', 'code')->ignore($agencyId)];
        }

        if (Schema::hasColumn('agencies', 'email')) {
            $rules['email'] = ['nullable', 'email', 'max:255'];
        }

        if (Schema::hasColumn('agencies', 'status')) {
            $rules['status'] = ['sometimes', 'string', 'max:50'];
        }

        $data = $request->validate($rules);
        $location = $locations?->resolve($data, required: $agency === null);

        if ($location && Schema::hasColumn('agencies', 'location_id')) {
            $data['location_id'] = $location->getKey();
        }

        if ($location && Schema::hasColumn('agencies', 'latitude')) {
            $data['latitude'] = $location->latitude;
        }

        if ($location && Schema::hasColumn('agencies', 'longitude')) {
            $data['longitude'] = $location->longitude;
        }

        return collect($data)
            ->filter(fn ($value, string $column): bool => Schema::hasColumn('agencies', $column))
            ->all();
    }
}
