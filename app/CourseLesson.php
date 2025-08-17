&lt;?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CourseLesson extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'slug',
        'description',
        'content',
        'video_url',
        'video_duration',
        'resources',
        'sort_order',
        'is_preview',
        'is_published',
        'lesson_type'
    ];

    protected $casts = [
        'resources' =&gt; 'array',
        'is_preview' =&gt; 'boolean',
        'is_published' =&gt; 'boolean'
    ];

    /**
     * Get the course that owns this lesson
     */
    public function course()
    {
        return $this-&gt;belongsTo(Course::class);
    }

    /**
     * Scope to get published lessons
     */
    public function scopePublished($query)
    {
        return $query-&gt;where('is_published', true);
    }

    /**
     * Scope to get preview lessons
     */
    public function scopePreview($query)
    {
        return $query-&gt;where('is_preview', true);
    }

    /**
     * Scope to order by sort order
     */
    public function scopeOrdered($query)
    {
        return $query-&gt;orderBy('sort_order');
    }

    /**
     * Get the route key name for Laravel
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get formatted video duration
     */
    public function getFormattedDurationAttribute()
    {
        if ($this-&gt;video_duration) {
            return $this-&gt;video_duration;
        }
        return 'N/A';
    }

    /**
     * Get lesson type badge HTML
     */
    public function getTypeBadgeAttribute()
    {
        $badges = [
            'video' =&gt; '&lt;span class="badge badge-primary"&gt;&lt;i class="fas fa-play"&gt;&lt;/i&gt; Video&lt;/span&gt;',
            'text' =&gt; '&lt;span class="badge badge-info"&gt;&lt;i class="fas fa-file-alt"&gt;&lt;/i&gt; Text&lt;/span&gt;',
            'quiz' =&gt; '&lt;span class="badge badge-warning"&gt;&lt;i class="fas fa-question-circle"&gt;&lt;/i&gt; Quiz&lt;/span&gt;',
            'assignment' =&gt; '&lt;span class="badge badge-success"&gt;&lt;i class="fas fa-tasks"&gt;&lt;/i&gt; Assignment&lt;/span&gt;'
        ];

        return $badges[$this-&gt;lesson_type] ?? '&lt;span class="badge badge-secondary"&gt;Unknown&lt;/span&gt;';
    }

    /**
     * Get embedded video HTML for YouTube/Vimeo
     */
    public function getEmbedVideoAttribute()
    {
        if (!$this-&gt;video_url) {
            return null;
        }

        // YouTube
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&amp;]v=)|youtu\.be\/)([^"&amp;?\/\s]{11})/', $this-&gt;video_url, $matches)) {
            $videoId = $matches[1];
            return '&lt;iframe width="100%" height="315" src="https://www.youtube.com/embed/' . $videoId . '" frameborder="0" allowfullscreen&gt;&lt;/iframe&gt;';
        }

        // Vimeo
        if (preg_match('/(?:vimeo\.com\/)([0-9]+)/', $this-&gt;video_url, $matches)) {
            $videoId = $matches[1];
            return '&lt;iframe src="https://player.vimeo.com/video/' . $videoId . '" width="100%" height="315" frameborder="0" allowfullscreen&gt;&lt;/iframe&gt;';
        }

        return null;
    }

    /**
     * Check if lesson has downloadable resources
     */
    public function hasResources()
    {
        return is_array($this-&gt;resources) &amp;&amp; count($this-&gt;resources) &gt; 0;
    }

    /**
     * Get formatted resources for display
     */
    public function getFormattedResourcesAttribute()
    {
        if (!$this-&gt;hasResources()) {
            return [];
        }

        $formatted = [];
        foreach ($this-&gt;resources as $resource) {
            $formatted[] = [
                'name' =&gt; $resource['name'] ?? 'Resource',
                'url' =&gt; $resource['url'] ?? '#',
                'type' =&gt; $resource['type'] ?? 'file',
                'size' =&gt; $resource['size'] ?? null
            ];
        }

        return $formatted;
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($lesson) {
            if (empty($lesson-&gt;slug)) {
                $lesson-&gt;slug = Str::slug($lesson-&gt;title);
            }
        });

        static::updating(function ($lesson) {
            if ($lesson-&gt;isDirty('title') &amp;&amp; empty($lesson-&gt;slug)) {
                $lesson-&gt;slug = Str::slug($lesson-&gt;title);
            }
        });
    }
}
