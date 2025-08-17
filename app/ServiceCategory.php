&lt;?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ServiceCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_active' =&gt; 'boolean'
    ];

    /**
     * Get services in this category
     */
    public function services()
    {
        return $this-&gt;hasMany(Service::class, 'category_id');
    }

    /**
     * Scope to get active categories
     */
    public function scopeActive($query)
    {
        return $query-&gt;where('is_active', true);
    }

    /**
     * Scope to order by sort order
     */
    public function scopeOrdered($query)
    {
        return $query-&gt;orderBy('sort_order')-&gt;orderBy('name');
    }

    /**
     * Get the route key name
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get icon HTML
     */
    public function getIconHtmlAttribute()
    {
        if ($this-&gt;icon) {
            return '&lt;i class="' . $this-&gt;icon . '" style="color: ' . $this-&gt;color . '"&gt;&lt;/i&gt;';
        }
        return '&lt;i class="fas fa-cog" style="color: ' . $this-&gt;color . '"&gt;&lt;/i&gt;';
    }

    /**
     * Get services count
     */
    public function getServicesCountAttribute()
    {
        return $this-&gt;services()-&gt;active()-&gt;count();
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category-&gt;slug)) {
                $category-&gt;slug = Str::slug($category-&gt;name);
            }
        });

        static::updating(function ($category) {
            if ($category-&gt;isDirty('name') &amp;&amp; empty($category-&gt;slug)) {
                $category-&gt;slug = Str::slug($category-&gt;name);
            }
        });
    }
}
