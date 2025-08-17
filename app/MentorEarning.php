&lt;?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MentorEarning extends Model
{
    protected $fillable = [
        'mentor_id',
        'course_id',
        'student_id',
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
     * Get the mentor that owns this earning
     */
    public function mentor()
    {
        return $this-&gt;belongsTo(Mentor::class, 'mentor_id');
    }

    /**
     * Get the course associated with this earning
     */
    public function course()
    {
        return $this-&gt;belongsTo(Course::class, 'course_id');
    }

    /**
     * Get the student associated with this earning
     */
    public function student()
    {
        return $this-&gt;belongsTo(Student::class, 'student_id');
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
     * Generate unique transaction ID
     */
    public static function generateTransactionId($mentorId, $courseId = null)
    {
        $prefix = 'MTRN';
        $timestamp = now()-&gt;format('YmdHis');
        $random = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);
        
        return $prefix . '-' . $mentorId . '-' . $timestamp . '-' . $random;
    }

    /**
     * Calculate platform fee based on amount
     */
    public static function calculatePlatformFee($amount, $feePercentage = 15)
    {
        return ($amount * $feePercentage) / 100;
    }
}
