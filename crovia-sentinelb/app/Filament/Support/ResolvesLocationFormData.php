<?php

namespace App\Filament\Support;

use App\Services\LocationResolver;
use Illuminate\Support\Facades\Schema;

trait ResolvesLocationFormData
{
    protected function mutateLocationFormData(array $data, string $table, bool $required = true, bool $copyCoordinates = false): array
    {
        $location = app(LocationResolver::class)->resolve($data, $required);
        $data = app(LocationResolver::class)->cleanFormData($data);

        if ($location && Schema::hasColumn($table, 'location_id')) {
            $data['location_id'] = $location->getKey();
        }

        if ($location && $copyCoordinates) {
            if (Schema::hasColumn($table, 'latitude')) {
                $data['latitude'] = $location->latitude;
            }

            if (Schema::hasColumn($table, 'longitude')) {
                $data['longitude'] = $location->longitude;
            }
        }

        return collect($data)
            ->filter(fn ($value, string $column): bool => Schema::hasColumn($table, $column))
            ->all();
    }

    protected function fillLocationFormData(array $data): array
    {
        return app(LocationResolver::class)->fillVirtualFields($data);
    }
}
