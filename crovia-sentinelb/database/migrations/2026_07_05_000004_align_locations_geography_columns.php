<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('locations')) {
            return;
        }

        Schema::table('locations', function (Blueprint $table): void {
            if (! Schema::hasColumn('locations', 'country_id')) {
                $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('locations', 'region_id')) {
                $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('locations', 'city_id')) {
                $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('locations', 'district_id')) {
                $table->foreignId('district_id')->nullable()->constrained()->nullOnDelete();
            }

            if (Schema::hasTable('neighborhoods') && ! Schema::hasColumn('locations', 'neighborhood_id')) {
                $table->foreignId('neighborhood_id')->nullable()->constrained()->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('locations')) {
            return;
        }

        if (! Schema::hasColumn('locations', 'country')
            && ! Schema::hasColumn('locations', 'city')
            && ! Schema::hasColumn('locations', 'district')) {
            return;
        }

        Schema::table('locations', function (Blueprint $table): void {
            foreach (['neighborhood_id', 'district_id', 'city_id', 'region_id', 'country_id'] as $column) {
                if (Schema::hasColumn('locations', $column)) {
                    $table->dropConstrainedForeignId($column);
                }
            }
        });
    }
};
