<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $fillable = [
        'title', 'slug', 'short_description', 'description', 'icon', 'image',
        'price', 'discount_price', 'price_type', 'features', 'is_featured', 'is_active', 'sort_order',
        'meta_title', 'meta_description', 'meta_keywords', 'category_id', 'delivery_time',
        'revisions_included', 'requirements'
    ];

    protected $casts = [
        'features' => 'array',
        'requirements' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2'
    ];

    /**
     * Get the category that owns the service
     */
    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    /**
     * Get orders for this service
     */
    public function orders()
    {
        return $this->hasMany(ServiceOrder::class);
    }

    public static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('title') && empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get the final price (with discount if available)
     */
    public function getFinalPriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }

    /**
     * Get discount percentage
     */
    public function getDiscountPercentageAttribute()
    {
        if ($this->discount_price && $this->price > 0) {
            return round((($this->price - $this->discount_price) / $this->price) * 100);
        }
        return 0;
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        if ($this->discount_price) {
            return '<span class="text-muted"><del>$' . number_format($this->price, 2) . '</del></span> <span class="text-primary font-weight-bold">$' . number_format($this->discount_price, 2) . '</span>';
        }
        return '<span class="text-primary font-weight-bold">$' . number_format($this->price, 2) . '</span>';
    }

    /**
     * Get service image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('template/img/placeholder-service.jpg');
    }

    /**
     * Get total orders count
     */
    public function getOrdersCountAttribute()
    {
        return $this->orders()->count();
    }

    /**
     * Get completed orders count
     */
    public function getCompletedOrdersCountAttribute()
    {
        return $this->orders()->completed()->count();
    }

    /**
     * Get average rating (placeholder for future implementation)
     */
    public function getAverageRatingAttribute()
    {
        // Placeholder - implement when reviews are added
        return 4.5;
    }

    /**
     * Check if service is discounted
     */
    public function isDiscounted()
    {
        return $this->discount_price && $this->discount_price < $this->price;
    }

    /**
     * Get requirements as formatted list
     */
    public function getFormattedRequirementsAttribute()
    {
        if (!is_array($this->requirements)) {
            return [];
        }
        return $this->requirements;
    }
}
