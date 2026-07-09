<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {

            $table->id();

            $table->string('app_name')
                ->default('Crovia Sentinel');

            $table->text('app_description')
                ->nullable();

            $table->string('logo')
                ->nullable();

            $table->string('favicon')
                ->nullable();

            $table->string('primary_color')
                ->default('#FF6B00');

            $table->string('secondary_color')
                ->default('#1565C0');

            $table->string('support_email')
                ->nullable();

            $table->string('support_phone')
                ->nullable();

            $table->text('address')
                ->nullable();

            $table->string('facebook_url')
                ->nullable();

            $table->string('twitter_url')
                ->nullable();

            $table->string('linkedin_url')
                ->nullable();

            $table->string('instagram_url')
                ->nullable();

            $table->string('whatsapp_number')
                ->nullable();

            $table->foreignId('default_country_id')
                ->nullable()
                ->constrained('countries')
                ->nullOnDelete();

            $table->boolean('enable_registration')
                ->default(true);

            $table->boolean('enable_sos')
                ->default(true);

            $table->boolean('enable_predictions')
                ->default(true);

            $table->string('smtp_host')
                ->nullable();

            $table->string('smtp_port')
                ->nullable();

            $table->string('smtp_username')
                ->nullable();

            $table->text('smtp_password')
                ->nullable();

            $table->string('smtp_encryption')
                ->nullable();

            $table->text('google_maps_api_key')
                ->nullable();

            $table->string('sms_provider')
                ->nullable();

            $table->text('sms_api_key')
                ->nullable();

            $table->boolean('maintenance_mode')
                ->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};