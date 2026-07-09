<?php

namespace App\Models;

use App\Services\GeoLocationService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Location extends Model
{
    use HasFactory;

    protected $fillable=[
        'country_id',
        'region_id',
        'city_id',
        'district_id',
        'neighborhood_id',
        'country',
        'city',
        'district',
        'address',
        'latitude',
        'longitude',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $location): void {
            $location->syncLegacyGeographyColumns();

            if (! $location->shouldGeocode()) {
                return;
            }

            $coordinates = app(GeoLocationService::class)->geocode($location->buildGeocodeQuery());

            if ($coordinates !== null) {
                $location->latitude = $coordinates['latitude'];
                $location->longitude = $coordinates['longitude'];
            }
        });
    }

    protected function shouldGeocode(): bool
    {
        if (! $this->exists && filled($this->latitude) && filled($this->longitude)) {
            return false;
        }

        return ! empty($this->address) && (
            (empty($this->latitude) || empty($this->longitude))
            || $this->isDirty('address')
            || $this->isDirty('country_id')
            || $this->isDirty('region_id')
            || $this->isDirty('city_id')
            || $this->isDirty('district_id')
            || $this->isDirty('city')
            || $this->isDirty('country')
            || $this->isDirty('district')
        );
    }

    protected function buildGeocodeQuery(): string
    {
        $parts = array_values(array_filter([
            $this->address,
            $this->geographyName('city'),
            $this->geographyName('district'),
            $this->geographyName('country'),
        ], function ($value): bool {
            return is_string($value) && trim($value) !== '';
        }));

        return implode(', ', $parts);
    }

    protected function syncLegacyGeographyColumns(): void
    {
        foreach ([
            'country' => ['table' => 'countries', 'foreign_key' => 'country_id'],
            'city' => ['table' => 'cities', 'foreign_key' => 'city_id'],
            'district' => ['table' => 'districts', 'foreign_key' => 'district_id'],
        ] as $column => $config) {
            if (! Schema::hasColumn('locations', $column)
                || ! Schema::hasColumn('locations', $config['foreign_key'])
                || ! Schema::hasTable($config['table'])
                || ! $this->getAttribute($config['foreign_key'])) {
                continue;
            }

            $name = app('db')
                ->table($config['table'])
                ->where('id', $this->getAttribute($config['foreign_key']))
                ->value('name');

            if (filled($name)) {
                $this->setAttribute($column, $name);
            }
        }
    }

    protected function geographyName(string $column): ?string
    {
        $value = $this->getAttribute($column);

        if (filled($value)) {
            return (string) $value;
        }

        $foreignKey = "{$column}_id";

        if (! Schema::hasColumn('locations', $foreignKey) || ! $this->getAttribute($foreignKey)) {
            return null;
        }

        $table = match ($column) {
            'country' => 'countries',
            'city' => 'cities',
            'district' => 'districts',
            default => null,
        };

        if (! $table || ! Schema::hasTable($table)) {
            return null;
        }

        return app('db')
            ->table($table)
            ->where('id', $this->getAttribute($foreignKey))
            ->value('name');
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function incidents()
    {
        return $this->hasMany(
            Incident::class
        );
    }

    public function agencies()
    {
        return $this->hasMany(
            Agency::class
        );
    }
}
