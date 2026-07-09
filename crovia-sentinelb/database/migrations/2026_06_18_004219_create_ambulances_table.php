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
        Schema::create('ambulances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agency_id')->nullable()->constrained();

            $table->string('registration_number')->unique();

            $table->string('model')->nullable();

            $table->integer('capacity')->default(2);

            $table->enum('status', [

                'available',
                'busy',
                'maintenance',
                'offline',
            ]);

            $table->string('status')->default('available');

            $table->decimal('latitude',10,7)->nullable();

            $table->decimal('longitude',10,7)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ambulances');
    }
};
