<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ExternalProject extends Model
{
    protected $fillable = [
        'external_id',
        'platform',
        'title',
        'description',
        'category',
        'skills',
        'budget_min',
        'budget_max',
        'budget_type',
        'country',
        'client_location',
        'experience_level',
        'duration',
        'external_url',
        'status',
        'posted_at',
        'deadline',
        'proposals_count',
        'is_featured',
        'is_active',
        'last_checked_at'
    ];

    protected $casts = [
        'skills' => 'array',
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
        'posted_at' => 'datetime',
        'deadline' => 'datetime',
        'last_checked_at' => 'datetime',
        'is_featured' => 'boolean',
        'is_active' => 'boolean'
    ];

    protected $dates = [
        'posted_at',
        'deadline',
        'last_checked_at',
        'created_at',
        'updated_at'
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', 'open');
    }

    public function scopeByCountry($query, $countries)
    {
        if (is_string($countries)) {
            $countries = [$countries];
        }
        return $query->whereIn('country', $countries);
    }

    public function scopeByPlatform($query, $platform)
    {
        return $query->where('platform', $platform);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeBySkills($query, $skills)
    {
        if (is_string($skills)) {
            $skills = [$skills];
        }
        
        foreach ($skills as $skill) {
            $query->whereJsonContains('skills', $skill);
        }
        
        return $query;
    }

    public function scopeByBudgetRange($query, $min = null, $max = null)
    {
        if ($min !== null) {
            $query->where(function($q) use ($min) {
                $q->where('budget_min', '>=', $min)
                  ->orWhere('budget_max', '>=', $min);
            });
        }
        
        if ($max !== null) {
            $query->where(function($q) use ($max) {
                $q->where('budget_max', '<=', $max)
                  ->orWhere('budget_min', '<=', $max);
            });
        }
        
        return $query;
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('posted_at', '>=', Carbon::now()->subDays($days));
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Accessor methods
    public function getBudgetDisplayAttribute()
    {
        if ($this->budget_min && $this->budget_max) {
            return '$' . number_format($this->budget_min, 0) . ' - $' . number_format($this->budget_max, 0);
        } elseif ($this->budget_min) {
            return '$' . number_format($this->budget_min, 0) . '+';
        } elseif ($this->budget_max) {
            return 'Up to $' . number_format($this->budget_max, 0);
        }
        return 'Budget not specified';
    }

    public function getTimeAgoAttribute()
    {
        return $this->posted_at ? $this->posted_at->diffForHumans() : 'Unknown';
    }

    public function getExperienceLevelDisplayAttribute()
    {
        return ucfirst($this->experience_level);
    }

    public function getPlatformDisplayAttribute()
    {
        $platforms = [
            'upwork' => 'Upwork',
            'freelancer' => 'Freelancer.com',
            'fiverr' => 'Fiverr',
            'guru' => 'Guru',
            'toptal' => 'Toptal'
        ];
        
        return $platforms[$this->platform] ?? ucfirst($this->platform);
    }

    // Methods
    public function isExpired()
    {
        return $this->deadline && $this->deadline->isPast();
    }

    public function isNew($days = 3)
    {
        return $this->posted_at && $this->posted_at->diffInDays() <= $days;
    }

    public function hasSkill($skill)
    {
        return in_array(strtolower($skill), array_map('strtolower', $this->skills ?? []));
    }

    public function markAsChecked()
    {
        $this->update(['last_checked_at' => now()]);
    }

    public function updateStatus($status)
    {
        $validStatuses = ['open', 'closed', 'assigned', 'expired'];
        
        if (in_array($status, $validStatuses)) {
            $this->update([
                'status' => $status,
                'is_active' => $status === 'open',
                'last_checked_at' => now()
            ]);
        }
    }

    // Static methods
    public static function getAvailableCountries()
    {
        return ['USA', 'UK', 'Canada', 'Australia'];
    }

    public static function getAvailablePlatforms()
    {
        return [
            'upwork' => 'Upwork',
            'freelancer' => 'Freelancer.com',
            'fiverr' => 'Fiverr'
        ];
    }

    public static function getPopularCategories()
    {
        return [
            'web-development',
            'mobile-development',
            'design',
            'writing',
            'marketing',
            'data-entry',
            'virtual-assistant',
            'translation',
            'video-editing',
            'seo'
        ];
    }
}
