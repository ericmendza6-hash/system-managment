<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Attributes that can be mass assigned.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'password_changed',
        'username',
        'status',
        'last_login_at',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Attributes hidden from arrays / JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'password_changed' => 'boolean',
            'status' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Get the Role belonging to this user.
     *
     * The users table stores the role name,
     * while roles.name contains the matching role.
     */
    public function userRole()
    {
        return $this->belongsTo(
            Role::class,
            'role',
            'name'
        );
    }

    /**
     * Get all permissions assigned to this user's role.
     */
    public function permissions()
    {
        return $this->userRole
            ? $this->userRole->permissions
            : collect();
    }

    /**
     * Check whether the user has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        // Admin has full access.
        if ($this->role === 'admin') {
            return true;
        }

        return $this->permissions()
            ->contains('name', $permission);
    }
    
}