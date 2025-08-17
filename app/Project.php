<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Project extends Model
{
    protected $fillable = [
        'title', 'description', 'requirements', 'budget_min', 'budget_max', 
        'budget_type', 'project_duration', 'experience_level', 'skills_required', 
        'attachments', 'status', 'client_id', 'assigned_freelancer_id', 
        'deadline', 'assigned_at', 'started_at', 'completed_at', 
        'is_featured', 'is_active', 'priority', 'total_amount', 'paid_amount', 'remaining_amount'
    ];

    protected $casts = [
        'skills_required' => 'array',
        'attachments' => 'array',
        'deadline' => 'datetime',
        'assigned_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function assignedFreelancer()
    {
        return $this->belongsTo(Freelancer::class, 'assigned_freelancer_id');
    }

    public function applications()
    {
        return $this->hasMany(ProjectApplication::class);
    }

    public function milestones()
    {
        return $this->hasMany(ProjectMilestone::class)->orderBy('order');
    }

    public function messages()
    {
        return $this->hasMany(ProjectMessage::class)->orderBy('created_at');
    }

    public function files()
    {
        return $this->hasMany(ProjectFile::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Mutators & Accessors
    public function getBudgetRangeAttribute()
    {
        if ($this->budget_min && $this->budget_max) {
            return "$" . number_format($this->budget_min, 2) . " - $" . number_format($this->budget_max, 2);
        }
        if ($this->budget_min) {
            return "$" . number_format($this->budget_min, 2) . "+";
        }
        if ($this->budget_max) {
            return "Up to $" . number_format($this->budget_max, 2);
        }
        return 'Budget not specified';
    }

    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'open' => 'bg-success',
            'assigned' => 'bg-warning',
            'in_progress' => 'bg-info',
            'completed' => 'bg-primary',
            'cancelled' => 'bg-danger'
        ];

        return $classes[$this->status] ?? 'bg-secondary';
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'open' => 'Open',
            'assigned' => 'Assigned',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled'
        ];

        return $labels[$this->status] ?? 'Unknown';
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getApplicationsCountAttribute()
    {
        return $this->applications()->count();
    }

    // Helper methods
    public function canApply($freelancerId = null)
    {
        if (!$freelancerId) {
            return false;
        }

        return $this->status === 'open' && 
               $this->is_active && 
               !$this->applications()->where('freelancer_id', $freelancerId)->exists();
    }

    public function assignTo($freelancerId)
    {
        $this->update([
            'assigned_freelancer_id' => $freelancerId,
            'status' => 'assigned',
            'assigned_at' => now()
        ]);
    }

    public function startProject()
    {
        $this->update([
            'status' => 'in_progress',
            'started_at' => now()
        ]);
    }

    public function completeProject()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);
    }

    public function isOverdue()
    {
        return $this->deadline && $this->deadline->isPast() && !in_array($this->status, ['completed', 'cancelled']);
    }

    public function getDaysUntilDeadline()
    {
        if (!$this->deadline) {
            return null;
        }
        
        return now()->diffInDays($this->deadline, false);
    }
}
