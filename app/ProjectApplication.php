<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProjectApplication extends Model
{
    protected $fillable = [
        'project_id', 'freelancer_id', 'cover_letter', 'proposed_budget', 
        'proposed_timeline', 'attachments', 'status', 'client_feedback', 
        'reviewed_at'
    ];

    protected $casts = [
        'attachments' => 'array',
        'reviewed_at' => 'datetime',
        'proposed_budget' => 'decimal:2'
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function freelancer()
    {
        return $this->belongsTo(Freelancer::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Pending Review',
            'reviewed' => 'Under Review',
            'accepted' => 'Accepted',
            'rejected' => 'Rejected'
        ];

        return $labels[$this->status] ?? 'Unknown';
    }

    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'pending' => 'bg-secondary',
            'reviewed' => 'bg-info',
            'accepted' => 'bg-success',
            'rejected' => 'bg-danger'
        ];

        return $classes[$this->status] ?? 'bg-secondary';
    }

    public function getFormattedBudgetAttribute()
    {
        return $this->proposed_budget ? '$' . number_format($this->proposed_budget, 2) : 'Not specified';
    }

    // Helper methods
    public function accept($clientFeedback = null)
    {
        $this->update([
            'status' => 'accepted',
            'client_feedback' => $clientFeedback,
            'reviewed_at' => now()
        ]);

        // Assign project to this freelancer
        $this->project->assignTo($this->freelancer_id);
    }

    public function reject($clientFeedback = null)
    {
        $this->update([
            'status' => 'rejected',
            'client_feedback' => $clientFeedback,
            'reviewed_at' => now()
        ]);
    }
}
