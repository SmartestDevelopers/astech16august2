&lt;?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FreelancerEarning extends Model
{
    protected $fillable = [
        'freelancer_id',
        'project_id',
        'transaction_id',
        'type',
        'amount',
        'platform_fee',
        'net_amount',
        'currency',
        'status',
        'description',
        'earned_at',
        'withdrawn_at'
    ];

    protected $casts = [
        'amount' =&gt; 'decimal:2',
        'platform_fee' =&gt; 'decimal:2',
        'net_amount' =&gt; 'decimal:2',
        'earned_at' =&gt; 'datetime',
        'withdrawn_at' =&gt; 'datetime'
    ];

    protected $dates = [
        'earned_at',
        'withdrawn_at'
    ];

    /**
     * Get the freelancer that owns this earning
     */
    public function freelancer()
    {
        return $this-&gt;belongsTo(FreelancerApplication::class, 'freelancer_id');
    }

    /**
     * Get the project associated with this earning
     */
    public function project()
    {
        return $this-&gt;belongsTo(Project::class, 'project_id');
    }

    /**
     * Scope to get earnings by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query-&gt;where('status', $status);
    }

    /**
     * Scope to get completed earnings
     */
    public function scopeCompleted($query)
    {
        return $query-&gt;where('status', 'completed');
    }

    /**
     * Scope to get pending earnings
     */
    public function scopePending($query)
    {
        return $query-&gt;where('status', 'pending');
    }

    /**
     * Get formatted amount
     */
    public function getFormattedAmountAttribute()
    {
        return $this-&gt;currency . ' ' . number_format($this-&gt;amount, 2);
    }

    /**
     * Get formatted net amount
     */
    public function getFormattedNetAmountAttribute()
    {
        return $this-&gt;currency . ' ' . number_format($this-&gt;net_amount, 2);
    }

    /**
     * Get status badge HTML
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' =&gt; '&lt;span class="badge badge-warning"&gt;Pending&lt;/span&gt;',
            'completed' =&gt; '&lt;span class="badge badge-success"&gt;Completed&lt;/span&gt;',
            'withdrawn' =&gt; '&lt;span class="badge badge-info"&gt;Withdrawn&lt;/span&gt;',
            'on_hold' =&gt; '&lt;span class="badge badge-danger"&gt;On Hold&lt;/span&gt;'
        ];

        return $badges[$this-&gt;status] ?? '&lt;span class="badge badge-secondary"&gt;Unknown&lt;/span&gt;';
    }

    /**
     * Calculate platform fee based on amount
     */
    public static function calculatePlatformFee($amount, $feePercentage = 10)
    {
        return ($amount * $feePercentage) / 100;
    }

    /**
     * Generate unique transaction ID
     */
    public static function generateTransactionId($freelancerId, $projectId = null)
    {
        $prefix = 'TXN';
        $timestamp = now()-&gt;format('YmdHis');
        $random = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);
        
        return $prefix . '-' . $freelancerId . '-' . $timestamp . '-' . $random;
    }
}
