&lt;?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FreelancerReview extends Model
{
    protected $fillable = [
        'freelancer_id',
        'client_id',
        'client_name',
        'client_email',
        'rating',
        'review',
        'project_type',
        'project_budget',
        'is_verified',
        'is_featured'
    ];

    protected $casts = [
        'rating' =&gt; 'integer',
        'project_budget' =&gt; 'decimal:2',
        'is_verified' =&gt; 'boolean',
        'is_featured' =&gt; 'boolean'
    ];

    /**
     * Get the freelancer that owns this review
     */
    public function freelancer()
    {
        return $this-&gt;belongsTo(FreelancerApplication::class, 'freelancer_id');
    }

    /**
     * Get the client who wrote this review
     */
    public function client()
    {
        return $this-&gt;belongsTo(ClientApplication::class, 'client_id');
    }

    /**
     * Scope to get verified reviews
     */
    public function scopeVerified($query)
    {
        return $query-&gt;where('is_verified', true);
    }

    /**
     * Scope to get featured reviews
     */
    public function scopeFeatured($query)
    {
        return $query-&gt;where('is_featured', true);
    }

    /**
     * Get star rating HTML
     */
    public function getStarRatingAttribute()
    {
        $stars = '';
        for ($i = 1; $i &lt;= 5; $i++) {
            if ($i &lt;= $this-&gt;rating) {
                $stars .= '&lt;i class="fas fa-star text-warning"&gt;&lt;/i&gt;';
            } else {
                $stars .= '&lt;i class="far fa-star text-muted"&gt;&lt;/i&gt;';
            }
        }
        return $stars;
    }

    /**
     * Get formatted project budget
     */
    public function getFormattedBudgetAttribute()
    {
        if ($this-&gt;project_budget) {
            return '$' . number_format($this-&gt;project_budget, 2);
        }
        return null;
    }

    /**
     * Get review excerpt
     */
    public function getExcerptAttribute($length = 100)
    {
        return str_limit($this-&gt;review, $length);
    }
}
