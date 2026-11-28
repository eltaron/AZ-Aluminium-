<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, \Illuminate\Contracts\Translation\HasLocalePreference
{
    /** Language of notifications / e-mails: the one last chosen in the site or panel. */
    public function preferredLocale(): ?string
    {
        return in_array($this->locale, ['en', 'nl', 'ar', 'de', 'fr', 'tr'], true) ? $this->locale : null;
    }

    use HasFactory, Notifiable, HasRoles, \App\Traits\HasTranslations;

    protected array $translatable = ['name'];

    protected $guarded = ['id'];

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'is_active', 'email_verified_at',
        'provider', 'provider_id', 'avatar',
        'employee_id', 'department', 'vehicle_plate', 'notification_preferences', 'api_token',
        'locale', 'skills', 'hourly_rate', 'staff_notes',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'notification_preferences' => 'array',
            'skills' => 'array',
            'hourly_rate' => 'decimal:2',
        ];
    }

    /**
     * Only staff roles may open the admin panel. Without this Filament allows every
     * logged-in user when APP_ENV=local and nobody in any other environment.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasAnyRole(['super-admin', 'admin', 'manager', 'staff']);
    }

    public function assignedOrders() { return $this->hasMany(Order::class, 'assigned_to'); }
    public function assignedAppointments() { return $this->hasMany(Appointment::class, 'assigned_to'); }
    public function assignedProjects() { return $this->hasMany(Project::class, 'assigned_to'); }
}
