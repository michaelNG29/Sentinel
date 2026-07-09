<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table): void {
            if (! Schema::hasColumn('reports', 'reporter_id')) {
                $table->foreignId('reporter_id')->nullable()->constrained('users')->nullOnDelete();
            }

            if (! Schema::hasColumn('reports', 'location_id')) {
                $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('reports', 'title')) {
                $table->string('title')->nullable();
            }

            if (! Schema::hasColumn('reports', 'description')) {
                $table->text('description')->nullable();
            }

            if (! Schema::hasColumn('reports', 'category')) {
                $table->string('category')->nullable();
            }

            if (! Schema::hasColumn('reports', 'priority')) {
                $table->string('priority')->default('medium');
            }

            if (! Schema::hasColumn('reports', 'status')) {
                $table->string('status')->default('pending');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table): void {
            foreach (['status', 'priority', 'category', 'description', 'title'] as $column) {
                if (Schema::hasColumn('reports', $column)) {
                    $table->dropColumn($column);
                }
            }

            if (Schema::hasColumn('reports', 'location_id')) {
                $table->dropConstrainedForeignId('location_id');
            }

            if (Schema::hasColumn('reports', 'reporter_id')) {
                $table->dropConstrainedForeignId('reporter_id');
            }
        });
    }
};
