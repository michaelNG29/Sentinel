<?php

namespace Tests\Feature;

use App\Models\Location;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LocationGeocodingTest extends TestCase
{
    public function test_location_geocodes_address_into_coordinates_when_missing(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });

        Http::fake([
            'https://nominatim.openstreetmap.org/search*' => Http::response([
                ['lat' => '3.8480', 'lon' => '11.5021'],
            ], 200),
        ]);

        $location = Location::create([
            'address' => 'Avenue de la Paix, Yaoundé',
        ]);

        $this->assertEquals(3.8480, (float) $location->latitude);
        $this->assertEquals(11.5021, (float) $location->longitude);
    }
}
