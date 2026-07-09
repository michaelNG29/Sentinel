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
        Schema::create('missing_person_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')
                ->nullable()
                ->constrained();

            $table->string('full_name');

            $table->integer('age')->nullable();

            $table->string('gender');

            $table->string('photo')->nullable();

            $table->date('missing_since');

            $table->text('last_seen_location');

            $table->text('description')->nullable();

            $table->string('status')
                ->default('missing');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('missing_person_reports');
    }
};
