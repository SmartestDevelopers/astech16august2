<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'bio', 'profile_image',
        'date_of_birth', 'gender', 'address', 'city', 'country', 
        'education_level', 'interests', 'is_active'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
        'interests' => 'array',
        'is_active' => 'boolean',
    ];

    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_student_enrollments')
                    ->withPivot('enrolled_at', 'progress', 'completed_at', 'status')
                    ->withTimestamps();
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id')->where('user_type', 'student');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(CourseReview::class, 'user_id')->where('user_type', 'student');
    }

    public function getProfileImageUrlAttribute()
    {
        return $this->profile_image 
            ? asset('storage/' . $this->profile_image) 
            : asset('images/default-avatar.png');
    }
}
