<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProjectMilestone extends Model
{
    protected $fillable = [
        'project_id', 'title', 'description', 'amount', 'due_date', 'status', 
        'deliverables', 'attachments', 'client_feedback', 'client_rating',
        'started_at', 'completed_at', 'approved_at', 'order'
    ];

    protected $casts = [
        'due_date' => 'date',
        'amount' => 'decimal:2',
        'attachments' => 'array',
        'client_rating' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function files()
    {
        return $this->hasMany(ProjectFile::class, 'milestone_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', '!=', 'completed')
                    ->where('due_date', '<', now());
    }

    // Accessors
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'pending' => 'bg-gray-100 text-gray-800',
            'in_progress' => 'bg-blue-100 text-blue-800',
            'completed' => 'bg-green-100 text-green-800',
        ];
        
        return $classes[$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    public function getIsOverdueAttribute()
    {
        return $this->status !== 'completed' && $this->due_date && $this->due_date->isPast();
    }
}
