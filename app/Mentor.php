<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Mentor extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'title',
        'company',
        'bio',
        'profile_image',
        'expertise_areas',
        'experience_years',
        'location',
        'available_remote',
        'available_time_slots',
        'session_rate',
        'currency',
        'max_mentees_per_month',
        'rating',
        'reviews_count',
        'mentoring_sessions_completed',
        'total_mentees',
        'linkedin_url',
        'twitter_url',
        'github_url',
        'personal_website',
        'languages',
        'mentoring_style',
        'success_stories',
        'is_verified',
        'is_featured',
        'is_active',
        'accepting_new_mentees',
        'last_active_at',
        // Form compatibility fields
        'profession',
        'education',
        'certifications',
        'availability',
        'mentorship_type',
        'linkedin',
        'portfolio_link',
        'picture',
        'willing_to_volunteer',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'expertise_areas' => 'array',
        'available_time_slots' => 'array',
        'languages' => 'array',
        'success_stories' => 'array',
        'available_remote' => 'boolean',
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'accepting_new_mentees' => 'boolean',
        'willing_to_volunteer' => 'boolean',
        'rating' => 'decimal:2',
        'session_rate' => 'decimal:2',
        'last_active_at' => 'datetime',
    ];

    /**
     * Hash the password when setting it
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    /**
     * Override create method to use raw SQL with proper parameter binding
     */
    public static function create(array $attributes = [])
    {
        // Use raw SQL with proper prepared statements to bypass Laravel's query builder issues
        $sql = "INSERT INTO mentors (name, email, password, phone, profession, experience_years, bio, education, certifications, availability, mentorship_type, linkedin, portfolio_link, picture, willing_to_volunteer, title, location, profile_image, linkedin_url, personal_website, expertise_areas, is_active, is_verified, accepting_new_mentees, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $attributes['name'] ?? null,
            $attributes['email'] ?? null,
            isset($attributes['password']) ? \Hash::make($attributes['password']) : null,
            $attributes['phone'] ?? null,
            $attributes['profession'] ?? null,
            $attributes['experience_years'] ?? null,
            $attributes['bio'] ?? null,
            $attributes['education'] ?? null,
            $attributes['certifications'] ?? null,
            $attributes['availability'] ?? null,
            $attributes['mentorship_type'] ?? null,
            $attributes['linkedin'] ?? null,
            $attributes['portfolio_link'] ?? null,
            $attributes['picture'] ?? null,
            isset($attributes['willing_to_volunteer']) ? (int)$attributes['willing_to_volunteer'] : 0,
            $attributes['title'] ?? null,
            $attributes['location'] ?? 'Not specified',
            $attributes['profile_image'] ?? null,
            $attributes['linkedin_url'] ?? null,
            $attributes['personal_website'] ?? null,
            isset($attributes['expertise_areas']) ? json_encode($attributes['expertise_areas']) : json_encode([]),
            isset($attributes['is_active']) ? (int)$attributes['is_active'] : 1,
            isset($attributes['is_verified']) ? (int)$attributes['is_verified'] : 0,
            isset($attributes['accepting_new_mentees']) ? (int)$attributes['accepting_new_mentees'] : 1,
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
        
        throw new \Exception('Failed to create mentor record');
    }

    /**
     * Relationship with courses
     */
    public function courses()
    {
        return $this->hasMany(\App\Course::class);
    }
}
