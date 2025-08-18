<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Freelancer extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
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
        // Form compatibility fields
        'profession',
        'region',
        'about',
        'portfolio_link',
        'linkedin',
        'fiverr',
        'facebook',
        'upwork',
        'picture',
        'apply_for_interview',
    ];

    protected $casts = [
        'skills' => 'array',
        'portfolio_links' => 'array',
        'languages' => 'array',
        'available_remote' => 'boolean',
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'apply_for_interview' => 'boolean',
        'rating' => 'decimal:1',
        'hourly_rate' => 'decimal:2',
        'last_active_at' => 'datetime',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Hash the password when setting it
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = \Hash::make($value);
    }

    /**
     * Override create method to use raw SQL with proper parameter binding
     */
    public static function create(array $attributes = [])
    {
        // Use raw SQL with proper prepared statements to bypass Laravel's query builder issues
        $sql = "INSERT INTO freelancers (name, email, password, phone, profession, region, about, portfolio_link, linkedin, fiverr, facebook, upwork, picture, apply_for_interview, title, bio, profile_image, skills, hourly_rate, currency, experience_years, experience_level, location, available_remote, availability_status, availability, rating, reviews_count, projects_completed, portfolio_links, portfolio_url, linkedin_url, github_url, website_url, languages, preferred_project_types, is_verified, is_featured, is_active, is_available, last_active_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $attributes['name'] ?? null,
            $attributes['email'] ?? null,
            isset($attributes['password']) ? \Hash::make($attributes['password']) : null,
            $attributes['phone'] ?? null,
            $attributes['profession'] ?? null,
            $attributes['region'] ?? null,
            $attributes['about'] ?? null,
            $attributes['portfolio_link'] ?? null,
            $attributes['linkedin'] ?? null,
            $attributes['fiverr'] ?? null,
            $attributes['facebook'] ?? null,
            $attributes['upwork'] ?? null,
            $attributes['picture'] ?? null,
            isset($attributes['apply_for_interview']) ? (int)$attributes['apply_for_interview'] : 0,
            $attributes['title'] ?? null,
            $attributes['bio'] ?? null,
            $attributes['profile_image'] ?? null,
            isset($attributes['skills']) ? json_encode($attributes['skills']) : json_encode([]),
            $attributes['hourly_rate'] ?? 0,
            $attributes['currency'] ?? 'USD',
            $attributes['experience_years'] ?? 1,
            $attributes['experience_level'] ?? null,
            $attributes['location'] ?? 'Not specified',
            isset($attributes['available_remote']) ? (int)$attributes['available_remote'] : 1,
            $attributes['availability_status'] ?? 'available',
            $attributes['availability'] ?? null,
            $attributes['rating'] ?? 0.0,
            $attributes['reviews_count'] ?? 0,
            $attributes['projects_completed'] ?? 0,
            isset($attributes['portfolio_links']) ? json_encode($attributes['portfolio_links']) : json_encode([]),
            $attributes['portfolio_url'] ?? null,
            $attributes['linkedin_url'] ?? null,
            $attributes['github_url'] ?? null,
            $attributes['website_url'] ?? null,
            isset($attributes['languages']) ? json_encode($attributes['languages']) : json_encode([]),
            $attributes['preferred_project_types'] ?? null,
            isset($attributes['is_verified']) ? (int)$attributes['is_verified'] : 0,
            isset($attributes['is_featured']) ? (int)$attributes['is_featured'] : 0,
            isset($attributes['is_active']) ? (int)$attributes['is_active'] : 1,
            isset($attributes['is_available']) ? (int)$attributes['is_available'] : 1,
            $attributes['last_active_at'] ?? null,
            now()->format('Y-m-d H:i:s'),
            now()->format('Y-m-d H:i:s')
        ];
        
        $pdo = \DB::connection()->getPdo();
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute($params);
        
        if ($result) {
            $id = $pdo->lastInsertId();
            return static::find($id);
        }
        
        throw new \Exception('Failed to create freelancer record');
    }
}
