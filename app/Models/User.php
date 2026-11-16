<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Give every newly created user the Member role unless a role was
     * explicitly assigned by server-side code (e.g. a seeder or an admin).
     * "role_id" is NOT mass assignable, so request input can never set it.
     */
    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if ($user->role_id === null) {
                $user->role_id = Role::idFor(Role::MEMBER);
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * The role assigned to this user (admin or member).
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Determine whether the user has at least one of the given roles.
     * Users without a role never match (fail closed).
     */
    public function hasRole(string ...$roles): bool
    {
        $current = strtolower((string) $this->role?->name);

        if ($current === '') {
            return false;
        }

        foreach ($roles as $role) {
            if ($current === strtolower(trim($role))) {
                return true;
            }
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(Role::ADMIN);
    }

    public function isMember(): bool
    {
        return $this->hasRole(Role::MEMBER);
    }
}
