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
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
           $table->foreignId('created_by')->constrained('users');

            $table->string('title')->nullable();

            $table->text('message');

            $table->enum('type',[
                'incident',
                'sos',
                'group',
                'missing_person',
                'system'
            ]);

            $table->enum('status',[
                'open',
                'closed',
                'archived',
            ]);

            $table->boolean('is_read')
                ->default(false);

            $table->timestamp('read_at')
                ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
