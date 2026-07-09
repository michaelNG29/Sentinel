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
        Schema::create('missing_people', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->enum('gender', ['male', 'female']);
            $table->string('age')->nullable();
            $table->string('photo');
            $table->string('last_seen_location')->nullable();
            $table->decimal('last_seen_latitude', 10, 7);
            $table->decimal('last_seen_longitude', 10, 7);
            $table->timestamp('last_seen_at')->nullable();
            $table->enum('status', ['missing', 'found', 'closed'])->default('missing');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('missing_people');
    }
};
