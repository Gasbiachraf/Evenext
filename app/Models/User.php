<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    public const ROLES = ['attendee', 'organizer', 'admin'];

    /** Roles are never mass assignable: see syncRoles(). */
    protected $fillable = ['name', 'email', 'password', 'phone'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /** Deleting the account would also delete tickets that people have paid for. */
    public function hasSales(): bool
    {
        return $this->tickets()->paid()->exists() || $this->events()->whereHas('tickets', fn ($q) => $q->paid())->exists();
    }

    public function roleName(): string
    {
        return $this->roles->first()->name ?? 'attendee';
    }
}
