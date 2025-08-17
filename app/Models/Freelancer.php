<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Freelancer extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'title',
        'bio',
        'profile_image',
        'skills',
        'hourly_rate',
        'currency',
        'experience_years',
        'experience_level',  // Add this for form compatibility
        'location',
        'available_remote',
        'availability_status',
        'availability',      // Add this for form compatibility
        'rating',
        'reviews_count',
        'projects_completed',
        'portfolio_links',
        'portfolio_url',     // Add this for form compatibility
        'linkedin_url',
        'github_url',
        'website_url',
        'languages',
        'preferred_project_types',
        'is_verified',
        'is_featured',
        'is_active',
        'is_available',      // Add this for form compatibility
        'last_active_at',
    ];

    protected $casts = [
        'skills' => 'array',
        'portfolio_links' => 'array',
        'languages' => 'array',
        'available_remote' => 'boolean',
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'rating' => 'decimal:1',
        'hourly_rate' => 'decimal:2',
        'last_active_at' => 'datetime',
    ];
}
