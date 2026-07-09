<?php

namespace App\Services;

use App\Models\Location;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class LocationResolver
{
    public const VIRTUAL_FIELDS = [
        'location_address',
        'location_country_id',
        'location_region_id',
        'location_city_id',
        'location_district_id',
        'location_neighborhood_id',
        'location_latitude',
        'location_longitude',
    ];

    public function resolve(array $data, bool $required = false): ?Location
    {
        if (! Schema::hasTable('locations')) {
            if ($required) {
                throw ValidationException::withMessages([
                    'location_address' => 'La table des localisations est indisponible.',
                ]);
            }

            return null;
        }

        $locationId = $this->integerValue($data['location_id'] ?? null);
        $payload = $this->payload($data);
        $hasNewLocationData = $this->hasNewLocationData($payload);

        if ($locationId && ! $hasNewLocationData) {
            return Location::query()->find($locationId);
        }

        if (! $hasNewLocationData) {
            if ($required) {
                throw ValidationException::withMessages([
                    'location_address' => 'Renseignez une adresse, utilisez la position GPS ou choisissez un lieu existant.',
                ]);
            }

            return null;
        }

        if (! isset($payload['latitude'], $payload['longitude']) && ! empty($payload['address'])) {
            $coordinates = app(GeoLocationService::class)->geocode($payload['address']);

            if ($coordinates !== null) {
                $payload['latitude'] = $coordinates['latitude'];
                $payload['longitude'] = $coordinates['longitude'];
            }
        }

        if ((! isset($payload['latitude'], $payload['longitude'])) && $locationId) {
            $location = Location::query()->find($locationId);

            if ($location && filled($location->latitude) && filled($location->longitude)) {
                return $location;
            }
        }

        if (! isset($payload['latitude'], $payload['longitude'])) {
            throw ValidationException::withMessages([
                'location_latitude' => 'Impossible de determiner les coordonnees. Utilisez le bouton GPS ou choisissez un lieu deja enregistre.',
            ]);
        }

        return $this->findExisting($payload) ?? Location::query()->create($payload);
    }

    public function cleanFormData(array $data): array
    {
        foreach (self::VIRTUAL_FIELDS as $field) {
            unset($data[$field]);
        }

        return $data;
    }

    public function fillVirtualFields(array $data): array
    {
        $locationId = $this->integerValue($data['location_id'] ?? null);

        if (! $locationId || ! Schema::hasTable('locations')) {
            return $data;
        }

        $location = Location::query()->find($locationId);

        if (! $location) {
            return $data;
        }

        $data['location_address'] = $location->address;
        $data['location_latitude'] = $location->latitude;
        $data['location_longitude'] = $location->longitude;

        foreach ([
            'country_id' => 'location_country_id',
            'region_id' => 'location_region_id',
            'city_id' => 'location_city_id',
            'district_id' => 'location_district_id',
            'neighborhood_id' => 'location_neighborhood_id',
        ] as $column => $field) {
            if (Schema::hasColumn('locations', $column)) {
                $data[$field] = $location->getAttribute($column);
            }
        }

        return $data;
    }

    private function payload(array $data): array
    {
        $payload = [];

        foreach ([
            'location_address' => 'address',
            'address' => 'address',
            'location_country_id' => 'country_id',
            'location_region_id' => 'region_id',
            'location_city_id' => 'city_id',
            'location_district_id' => 'district_id',
            'location_neighborhood_id' => 'neighborhood_id',
        ] as $source => $column) {
            if (! Schema::hasColumn('locations', $column) || ! array_key_exists($source, $data)) {
                continue;
            }

            $value = is_string($data[$source]) ? trim($data[$source]) : $data[$source];

            if (filled($value)) {
                $payload[$column] = $value;
            }
        }

        $latitude = $this->coordinateValue($data['location_latitude'] ?? $data['latitude'] ?? null);
        $longitude = $this->coordinateValue($data['location_longitude'] ?? $data['longitude'] ?? null);

        if ($latitude !== null && Schema::hasColumn('locations', 'latitude')) {
            $payload['latitude'] = $latitude;
        }

        if ($longitude !== null && Schema::hasColumn('locations', 'longitude')) {
            $payload['longitude'] = $longitude;
        }

        return $payload;
    }

    private function hasNewLocationData(array $payload): bool
    {
        return collect($payload)
            ->except(['latitude', 'longitude'])
            ->filter(fn ($value): bool => filled($value))
            ->isNotEmpty()
            || (isset($payload['latitude'], $payload['longitude']));
    }

    private function findExisting(array $payload): ?Location
    {
        $query = Location::query();

        if (isset($payload['latitude'], $payload['longitude'])) {
            $query->where('latitude', $payload['latitude'])
                ->where('longitude', $payload['longitude']);
        } elseif (! empty($payload['address']) && Schema::hasColumn('locations', 'address')) {
            $query->where('address', $payload['address']);
        } else {
            return null;
        }

        return $query->first();
    }

    private function coordinateValue(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_string($value)) {
            $value = str_replace(',', '.', trim($value));
        }

        return is_numeric($value) ? (float) $value : null;
    }

    private function integerValue(mixed $value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }
}
