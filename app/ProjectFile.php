<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProjectFile extends Model
{
    protected $fillable = [
        'project_id', 'milestone_id', 'original_name', 'stored_name', 'file_path',
        'file_type', 'file_size', 'uploaded_by_type', 'uploaded_by_id',
        'description', 'category', 'is_public'
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'file_size' => 'integer',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function milestone()
    {
        return $this->belongsTo(ProjectMilestone::class, 'milestone_id');
    }

    // Polymorphic relationship for uploader
    public function uploader()
    {
        $models = [
            'client' => 'App\Client',
            'freelancer' => 'App\Freelancer',
            'admin' => 'App\User'
        ];

        $model = $models[$this->uploaded_by_type] ?? null;
        
        if ($model) {
            return $this->belongsTo($model, 'uploaded_by_id');
        }
        
        return null;
    }

    // Scopes
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeRequirements($query)
    {
        return $query->where('category', 'requirement');
    }

    public function scopeDeliverables($query)
    {
        return $query->where('category', 'deliverable');
    }

    public function scopeReferences($query)
    {
        return $query->where('category', 'reference');
    }

    // Accessors
    public function getFileSizeHumanAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getFileUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }

    public function getUploaderNameAttribute()
    {
        $uploader = $this->uploader();
        if ($uploader) {
            return $uploader->name;
        }
        return 'Unknown';
    }

    // Helper methods
    public function isImage()
    {
        $imageTypes = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp'];
        $extension = strtolower(pathinfo($this->original_name, PATHINFO_EXTENSION));
        return in_array($extension, $imageTypes);
    }

    public function isDocument()
    {
        $docTypes = ['pdf', 'doc', 'docx', 'txt', 'rtf'];
        $extension = strtolower(pathinfo($this->original_name, PATHINFO_EXTENSION));
        return in_array($extension, $docTypes);
    }

    public function isArchive()
    {
        $archiveTypes = ['zip', 'rar', '7z', 'tar', 'gz'];
        $extension = strtolower(pathinfo($this->original_name, PATHINFO_EXTENSION));
        return in_array($extension, $archiveTypes);
    }

    public function getFileIconClass()
    {
        if ($this->isImage()) {
            return 'fas fa-image text-success';
        } elseif ($this->isDocument()) {
            return 'fas fa-file-alt text-primary';
        } elseif ($this->isArchive()) {
            return 'fas fa-file-archive text-warning';
        }
        return 'fas fa-file text-secondary';
    }
}
