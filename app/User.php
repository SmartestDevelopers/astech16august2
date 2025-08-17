<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'role', 'permissions', 'is_active', 'last_login_at'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'permissions' => 'array',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime'
    ];

    /**
     * Check if user has specific role
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is moderator
     */
    public function isModerator()
    {
        return $this->role === 'moderator';
    }

    /**
     * Check if user has specific permission
     */
    public function hasPermission($permission)
    {
        // Admins have all permissions
        if ($this->isAdmin()) {
            return true;
        }

        // Check user-specific permissions
        if (is_array($this->permissions) && in_array($permission, $this->permissions)) {
            return true;
        }

        // Check role-based permissions
        $rolePermissions = $this->getRolePermissions();
        return in_array($permission, $rolePermissions);
    }

    /**
     * Get role-based permissions
     */
    public function getRolePermissions()
    {
        $rolePermissions = [
            'admin' => UserRole::getAllPermissions(),
            'moderator' => [
                'users.view',
                'courses.view', 'courses.edit',
                'services.view', 'services.edit',
                'orders.view', 'orders.edit',
                'projects.view',
                'content.blogs', 'content.pages'
            ],
            'user' => [
                // Regular users have no admin permissions
            ]
        ];

        return $rolePermissions[$this->role] ?? [];
    }

    /**
     * Add permission to user
     */
    public function addPermission($permission)
    {
        $permissions = $this->permissions ?? [];
        
        if (!in_array($permission, $permissions)) {
            $permissions[] = $permission;
            $this->permissions = $permissions;
            $this->save();
        }

        return $this;
    }

    /**
     * Remove permission from user
     */
    public function removePermission($permission)
    {
        $permissions = $this->permissions ?? [];
        
        if (($key = array_search($permission, $permissions)) !== false) {
            unset($permissions[$key]);
            $this->permissions = array_values($permissions);
            $this->save();
        }

        return $this;
    }

    /**
     * Get user's full name or email
     */
    public function getDisplayNameAttribute()
    {
        return $this->name ?: $this->email;
    }

    /**
     * Get role badge HTML
     */
    public function getRoleBadgeAttribute()
    {
        $badges = [
            'admin' => '<span class="badge badge-danger">Admin</span>',
            'moderator' => '<span class="badge badge-warning">Moderator</span>',
            'user' => '<span class="badge badge-info">User</span>'
        ];

        return $badges[$this->role] ?? '<span class="badge badge-secondary">Unknown</span>';
    }

    /**
     * Get status badge HTML
     */
    public function getStatusBadgeAttribute()
    {
        if ($this->is_active) {
            return '<span class="badge badge-success">Active</span>';
        }
        return '<span class="badge badge-danger">Inactive</span>';
    }

    /**
     * Scope to get active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get users by role
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Update last login timestamp
     */
    public function updateLastLogin()
    {
        $this->last_login_at = now();
        $this->save();
    }

    /**
     * Get orders placed by this user
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get service orders placed by this user
     */
    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class);
    }
}
