<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeoLocationService
{
    public function geocode(string $address): ?array
    {
        $query = trim($address);

        if ($query === '') {
            return null;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'CroviaSentinel/1.0',
                    'Accept-Language' => 'fr',
                ])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'format' => 'jsonv2',
                    'q' => $query,
                    'limit' => 1,
                    'addressdetails' => 1,
                ]);
        } catch (\Throwable $exception) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $results = $response->json();

        if (! is_array($results) || empty($results[0])) {
            return null;
        }

        $result = $results[0];

        if (! isset($result['lat'], $result['lon'])) {
            return null;
        }

        return [
            'latitude' => (float) $result['lat'],
            'longitude' => (float) $result['lon'],
        ];
    }
}