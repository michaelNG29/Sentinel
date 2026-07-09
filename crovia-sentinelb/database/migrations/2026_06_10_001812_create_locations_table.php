<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {

        $table->id();

        $table->foreignId('country_id')->constrained();
        $table->foreignId('region_id')->constrained();
        $table->foreignId('city_id')->constrained();
        $table->foreignId('district_id')->constrained();
        $table->foreignId('neighborhood_id')->constrained();

        $table->string('address')->nullable();

        $table->decimal('latitude',10,7);

        $table->decimal('longitude',10,7);

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
