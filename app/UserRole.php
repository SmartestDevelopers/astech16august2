&lt;?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'permissions'
    ];

    protected $casts = [
        'permissions' =&gt; 'array'
    ];

    /**
     * Get users with this role
     */
    public function users()
    {
        return $this-&gt;hasMany(User::class, 'role', 'name');
    }

    /**
     * Check if role has specific permission
     */
    public function hasPermission($permission)
    {
        if (!is_array($this-&gt;permissions)) {
            return false;
        }

        return in_array($permission, $this-&gt;permissions);
    }

    /**
     * Add permission to role
     */
    public function addPermission($permission)
    {
        $permissions = $this-&gt;permissions ?? [];
        
        if (!in_array($permission, $permissions)) {
            $permissions[] = $permission;
            $this-&gt;permissions = $permissions;
            $this-&gt;save();
        }

        return $this;
    }

    /**
     * Remove permission from role
     */
    public function removePermission($permission)
    {
        $permissions = $this-&gt;permissions ?? [];
        
        if (($key = array_search($permission, $permissions)) !== false) {
            unset($permissions[$key]);
            $this-&gt;permissions = array_values($permissions);
            $this-&gt;save();
        }

        return $this;
    }

    /**
     * Get all available permissions
     */
    public static function getAllPermissions()
    {
        return [
            // User Management
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            
            // Course Management
            'courses.view',
            'courses.create',
            'courses.edit',
            'courses.delete',
            'courses.manage_content',
            
            // Service Management
            'services.view',
            'services.create',
            'services.edit',
            'services.delete',
            
            // Order Management
            'orders.view',
            'orders.edit',
            'orders.delete',
            'orders.refund',
            
            // Project Management
            'projects.view',
            'projects.create',
            'projects.edit',
            'projects.delete',
            
            // Financial Management
            'finances.view',
            'finances.reports',
            'finances.earnings',
            
            // System Settings
            'system.settings',
            'system.backup',
            'system.maintenance',
            
            // Content Management
            'content.blogs',
            'content.pages',
            'content.media',
            
            // Analytics
            'analytics.view',
            'analytics.export',
            
            // Communication
            'messages.send',
            'notifications.manage'
        ];
    }

    /**
     * Get permissions grouped by category
     */
    public static function getGroupedPermissions()
    {
        return [
            'User Management' =&gt; [
                'users.view' =&gt; 'View Users',
                'users.create' =&gt; 'Create Users',
                'users.edit' =&gt; 'Edit Users',
                'users.delete' =&gt; 'Delete Users'
            ],
            'Course Management' =&gt; [
                'courses.view' =&gt; 'View Courses',
                'courses.create' =&gt; 'Create Courses',
                'courses.edit' =&gt; 'Edit Courses',
                'courses.delete' =&gt; 'Delete Courses',
                'courses.manage_content' =&gt; 'Manage Course Content'
            ],
            'Service Management' =&gt; [
                'services.view' =&gt; 'View Services',
                'services.create' =&gt; 'Create Services',
                'services.edit' =&gt; 'Edit Services',
                'services.delete' =&gt; 'Delete Services'
            ],
            'Order Management' =&gt; [
                'orders.view' =&gt; 'View Orders',
                'orders.edit' =&gt; 'Edit Orders',
                'orders.delete' =&gt; 'Delete Orders',
                'orders.refund' =&gt; 'Process Refunds'
            ],
            'Financial Management' =&gt; [
                'finances.view' =&gt; 'View Finances',
                'finances.reports' =&gt; 'Financial Reports',
                'finances.earnings' =&gt; 'Manage Earnings'
            ],
            'System Administration' =&gt; [
                'system.settings' =&gt; 'System Settings',
                'system.backup' =&gt; 'System Backup',
                'system.maintenance' =&gt; 'Maintenance Mode',
                'analytics.view' =&gt; 'View Analytics',
                'analytics.export' =&gt; 'Export Data'
            ]
        ];
    }
}
