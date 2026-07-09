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
        Schema::create('dispatches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('agency_id')
            ->constrained()
            ->cascadeOnDelete();

            $table->foreignId('responder_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->enum('status',[
                'assigned',
                'accepted',
                'in_progress',
                'completed',
                'cancelled'
            ])->default('assigned');

            $table->timestamp('assigned_at');

            $table->timestamp('accepted_at')
                ->nullable();
            $table->timestamp('completed_at')
                ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispatches');
    }
};
