<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Incident;
use App\Models\NotificationLog;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\DatabaseNotification;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    public function incidents()
    {
        return $this->hasMany(Incident::class,'reporter_id');
    }

    public function sosAlerts()
    {
        return $this->hasMany(SosAlert::class);
    }

    public function missingPersons()
    {
        return $this->hasMany(MissingPerson::class,'reporter_id');
    }

    public function notifications()
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function responder()
    {
        return $this->hasOne(Responder::class);
    }

    public function conversations()
    {
        return $this->belongsToMany(
            Conversation::class
        );
    }

    public function messages()
    {
        return $this->hasMany(Message::class,'sender_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'gender',
        'password',
        'status',
        'avatar',
        'birth_date',
        'last_login_at',
        'agency_id',
        'region_id',
        'city_id',
        'district_id',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        return $this->hasAnyRole([
            'super_admin',
            'national_admin',
            'regional_admin',
            'city_admin',
            'district_admin',
            'agency_manager',
            'dispatcher',
            'responder',
        ]);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => trim($this->first_name.' '.$this->last_name),
        );
    }
}
