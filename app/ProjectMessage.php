<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProjectMessage extends Model
{
    protected $fillable = [
        'project_id', 'sender_type', 'sender_id', 'message', 'attachments',
        'message_type', 'is_read', 'read_at'
    ];

    protected $casts = [
        'attachments' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function sender()
    {
        return $this->morphTo();
    }

    // Polymorphic relationship for sender
    public function getSender()
    {
        $models = [
            'client' => 'App\Client',
            'freelancer' => 'App\Freelancer',
            'admin' => 'App\User'
        ];

        $model = $models[$this->sender_type] ?? null;
        
        if ($model) {
            return $model::find($this->sender_id);
        }
        
        return null;
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeByMessageType($query, $type)
    {
        return $query->where('message_type', $type);
    }

    public function scopeSystemMessages($query)
    {
        return $query->where('message_type', 'system');
    }

    // Accessors
    public function getSenderNameAttribute()
    {
        $sender = $this->getSender();
        if ($sender) {
            $type = ucfirst($this->sender_type);
            return $sender->name . " ({$type})";
        }
        
        return 'System';
    }

    public function getIsSystemMessageAttribute()
    {
        return $this->message_type === 'system';
    }

    // Helper methods
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }
}
