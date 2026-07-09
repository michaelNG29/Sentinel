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
        Schema::create('hospitals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->nullable()->constrained();

            $table->string('name');

            $table->enum('type', ['Public', 'Private', 'Militaty', 'Clinic', 'Health Center']);
            
            $table->string('phone')->nullable();

            $table->string('email')->nullable();

            $table->integer('capacity')->nullable();

            $table->integer('available_beds')->default(0);

            $table->boolean('emergency_service')->default(true);

            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hospitals');
    }
};
