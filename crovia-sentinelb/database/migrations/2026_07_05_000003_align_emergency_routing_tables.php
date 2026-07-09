<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table): void {
            if (! Schema::hasColumn('incidents', 'agency_id')) {
                $table->foreignId('agency_id')->nullable()->constrained()->nullOnDelete();
            }
        });

        Schema::table('sos_alerts', function (Blueprint $table): void {
            if (! Schema::hasColumn('sos_alerts', 'agency_id')) {
                $table->foreignId('agency_id')->nullable()->constrained()->nullOnDelete();
            }
        });

        Schema::table('reports', function (Blueprint $table): void {
            if (! Schema::hasColumn('reports', 'agency_id')) {
                $table->foreignId('agency_id')->nullable()->constrained()->nullOnDelete();
            }
        });

        Schema::table('dispatches', function (Blueprint $table): void {
            if (! Schema::hasColumn('dispatches', 'notes')) {
                $table->text('notes')->nullable();
            }
        });

        Schema::table('notification_logs', function (Blueprint $table): void {
            if (! Schema::hasColumn('notification_logs', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('notification_logs', 'agency_id')) {
                $table->foreignId('agency_id')->nullable()->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('notification_logs', 'title')) {
                $table->string('title')->nullable();
            }

            if (! Schema::hasColumn('notification_logs', 'message')) {
                $table->text('message')->nullable();
            }

            if (! Schema::hasColumn('notification_logs', 'recipient')) {
                $table->string('recipient')->nullable();
            }

            if (! Schema::hasColumn('notification_logs', 'status')) {
                $table->string('status')->default('pending');
            }

            if (! Schema::hasColumn('notification_logs', 'source_type')) {
                $table->string('source_type')->nullable();
            }

            if (! Schema::hasColumn('notification_logs', 'source_id')) {
                $table->unsignedBigInteger('source_id')->nullable();
            }

            if (! Schema::hasColumn('notification_logs', 'sent_at')) {
                $table->timestamp('sent_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('notification_logs', function (Blueprint $table): void {
            foreach (['sent_at', 'source_id', 'source_type', 'status', 'recipient', 'message', 'title'] as $column) {
                if (Schema::hasColumn('notification_logs', $column)) {
                    $table->dropColumn($column);
                }
            }

            if (Schema::hasColumn('notification_logs', 'agency_id')) {
                $table->dropConstrainedForeignId('agency_id');
            }

            if (Schema::hasColumn('notification_logs', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });

        Schema::table('dispatches', function (Blueprint $table): void {
            if (Schema::hasColumn('dispatches', 'notes')) {
                $table->dropColumn('notes');
            }
        });

        Schema::table('reports', function (Blueprint $table): void {
            if (Schema::hasColumn('reports', 'agency_id')) {
                $table->dropConstrainedForeignId('agency_id');
            }
        });

        Schema::table('sos_alerts', function (Blueprint $table): void {
            if (Schema::hasColumn('sos_alerts', 'agency_id')) {
                $table->dropConstrainedForeignId('agency_id');
            }
        });

        Schema::table('incidents', function (Blueprint $table): void {
            if (Schema::hasColumn('incidents', 'agency_id')) {
                $table->dropConstrainedForeignId('agency_id');
            }
        });
    }
};
