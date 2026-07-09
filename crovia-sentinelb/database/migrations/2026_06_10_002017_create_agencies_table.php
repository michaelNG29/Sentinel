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
        Schema::create('agencies', function (Blueprint $table) {

            $table->id();

            $table->string('name')->unique();
            $table->string('code')->unique();

            $table->enum('type', [
                'police',
                'gendarmerie',
                'fire_brigade',
                'hospital',
                'civil_protection',
                'municipality',
                'utility_company',
            ]);

            

            $table->string('phone')->nullable();

            $table->string('email')->nullable();

            $table->decimal('latitude',10,7)->nullable();

            $table->decimal('longitude',10,7)->nullable();

            $table->string('status')->default('active');


            $table->foreignId('country_id')->nullable();

            $table->foreignId('region_id')->nullable();

            $table->foreignId('city_id')->nullable();

            $table->foreignId('district_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agencies');
    }
};
