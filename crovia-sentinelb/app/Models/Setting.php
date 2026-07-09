<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [

        'app_name',
        'app_description',

        'logo',
        'favicon',

        'primary_color',
        'secondary_color',

        'support_email',
        'support_phone',

        'address',

        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',

        'whatsapp_number',

        'default_country_id',

        'enable_registration',
        'enable_sos',
        'enable_predictions',

        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_encryption',

        'google_maps_api_key',

        'sms_provider',
        'sms_api_key',

        'maintenance_mode'
    ];

    protected $casts = [

        'enable_registration' => 'boolean',
        'enable_sos' => 'boolean',
        'enable_predictions' => 'boolean',
        'maintenance_mode' => 'boolean',
    ];

    public static function defaults(): array
    {
        return [
            'app_name' => 'Crovia Sentinel',
            'app_description' => 'Plateforme intelligente de prevention et gestion des risques.',
            'primary_color' => '#2563EB',
            'secondary_color' => '#0F172A',
            'enable_registration' => true,
            'enable_sos' => true,
            'enable_predictions' => true,
            'maintenance_mode' => false,
        ];
    }

    public static function current(): self
    {
        return self::query()->firstOrCreate([], self::defaults());
    }

    public function country()
    {
        return $this->belongsTo(
            Country::class,
            'default_country_id'
        );
    }
}
