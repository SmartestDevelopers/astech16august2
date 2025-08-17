&lt;?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FreelancerPortfolio extends Model
{
    protected $fillable = [
        'freelancer_id',
        'title',
        'description',
        'image',
        'client_name',
        'project_url',
        'technologies_used',
        'project_budget',
        'completion_days',
        'sort_order',
        'is_featured'
    ];

    protected $casts = [
        'technologies_used' =&gt; 'array',
        'project_budget' =&gt; 'decimal:2',
        'is_featured' =&gt; 'boolean'
    ];

    /**
     * Get the freelancer that owns this portfolio item
     */
    public function freelancer()
    {
        return $this-&gt;belongsTo(FreelancerApplication::class, 'freelancer_id');
    }

    /**
     * Scope to get featured portfolio items
     */
    public function scopeFeatured($query)
    {
        return $query-&gt;where('is_featured', true);
    }

    /**
     * Get the portfolio image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this-&gt;image) {
            return asset('storage/' . $this-&gt;image);
        }
        return asset('template/img/placeholder-portfolio.jpg');
    }

    /**
     * Format technologies as comma-separated string
     */
    public function getTechnologiesStringAttribute()
    {
        if (is_array($this-&gt;technologies_used)) {
            return implode(', ', $this-&gt;technologies_used);
        }
        return '';
    }

    /**
     * Format project budget for display
     */
    public function getFormattedBudgetAttribute()
    {
        if ($this-&gt;project_budget) {
            return '$' . number_format($this-&gt;project_budget, 2);
        }
        return 'Budget not disclosed';
    }
}
