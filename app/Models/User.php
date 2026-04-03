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
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_image',
        'phone',
        'gender',
        'date_of_birth',
        'status',
        'address',
        'city',
        'state',
        'country',
        'pincode',
        'bio',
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
    ];

    /**
     * Get the role model for this user
     */
    public function roleModel()
    {
        return $this->belongsTo(Role::class, 'role', 'name');
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission($permission)
    {
        // Admin has all permissions
        if ($this->role === 'admin') {
            return true;
        }

        // Get user's role model
        $role = Role::where('name', $this->role)->first();
        
        if (!$role || !$role->is_active) {
            return false;
        }

        return $role->hasPermission($permission);
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole($role)
    {
        if (is_string($role)) {
            return $this->role === $role;
        }
        
        return $this->role === $role->name;
    }

    /**
     * Check if user can access a route based on permission
     */
    public function canAccess($permission)
    {
        return $this->hasPermission($permission);
    }

    /**
     * Get all permissions for this user
     */
    public function getPermissions()
    {
        if ($this->role === 'admin') {
            return Permission::all();
        }

        $role = Role::where('name', $this->role)->first();
        
        if (!$role) {
            return collect([]);
        }

        return $role->permissions;
    }
}
