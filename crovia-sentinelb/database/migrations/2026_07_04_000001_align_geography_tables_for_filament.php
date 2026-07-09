<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('countries', function (Blueprint $table): void {
            if (! Schema::hasColumn('countries', 'iso2')) {
                $table->string('iso2', 2)->nullable();
            }

            if (! Schema::hasColumn('countries', 'iso3')) {
                $table->string('iso3', 3)->nullable();
            }

            if (! Schema::hasColumn('countries', 'phone_code')) {
                $table->string('phone_code')->nullable();
            }

            if (! Schema::hasColumn('countries', 'currency')) {
                $table->string('currency')->nullable();
            }

            if (! Schema::hasColumn('countries', 'capital')) {
                $table->string('capital')->nullable();
            }

            if (! Schema::hasColumn('countries', 'flag')) {
                $table->string('flag')->nullable();
            }

            if (! Schema::hasColumn('countries', 'status')) {
                $table->boolean('status')->default(true);
            }
        });

        Schema::table('cities', function (Blueprint $table): void {
            if (! Schema::hasColumn('cities', 'country_id')) {
                $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('cities', 'name')) {
                $table->string('name')->nullable();
            }

            if (! Schema::hasColumn('cities', 'postal_code')) {
                $table->string('postal_code')->nullable();
            }

            if (! Schema::hasColumn('cities', 'population')) {
                $table->integer('population')->nullable();
            }
        });

        Schema::table('districts', function (Blueprint $table): void {
            if (! Schema::hasColumn('districts', 'region_id')) {
                $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('districts', 'city_id')) {
                $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('districts', 'name')) {
                $table->string('name')->nullable();
            }

            if (! Schema::hasColumn('districts', 'population')) {
                $table->integer('population')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('districts', function (Blueprint $table): void {
            foreach (['population', 'name', 'city_id', 'region_id'] as $column) {
                if (Schema::hasColumn('districts', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('cities', function (Blueprint $table): void {
            foreach (['population', 'postal_code', 'name', 'country_id'] as $column) {
                if (Schema::hasColumn('cities', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('countries', function (Blueprint $table): void {
            foreach (['status', 'flag', 'capital', 'currency', 'phone_code', 'iso3', 'iso2'] as $column) {
                if (Schema::hasColumn('countries', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
