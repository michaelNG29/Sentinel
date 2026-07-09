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
        Schema::create('responders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id') ->constrained() ->cascadeOnDelete();

            $table->foreignId('user_id') ->constrained() ->cascadeOnDelete();

            $table->foreignId('vehicle_id')->nullable();

            $table->string('badge_number') ->nullable();

            $table->enum('status', ['active', 'busy', 'offline'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responders');
    }
};
