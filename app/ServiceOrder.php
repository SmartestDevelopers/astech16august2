&lt;?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ServiceOrder extends Model
{
    protected $fillable = [
        'order_number',
        'service_id',
        'user_id',
        'student_id',
        'freelancer_id',
        'client_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'service_price',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'currency',
        'status',
        'payment_status',
        'payment_method',
        'payment_transaction_id',
        'service_details',
        'special_instructions',
        'delivery_date',
        'completed_at'
    ];

    protected $casts = [
        'service_details' =&gt; 'array',
        'service_price' =&gt; 'decimal:2',
        'discount_amount' =&gt; 'decimal:2',
        'tax_amount' =&gt; 'decimal:2',
        'total_amount' =&gt; 'decimal:2',
        'delivery_date' =&gt; 'datetime',
        'completed_at' =&gt; 'datetime'
    ];

    protected $dates = [
        'delivery_date',
        'completed_at'
    ];

    /**
     * Get the service associated with this order
     */
    public function service()
    {
        return $this-&gt;belongsTo(Service::class);
    }

    /**
     * Get the user who placed the order (regular user)
     */
    public function user()
    {
        return $this-&gt;belongsTo(User::class);
    }

    /**
     * Get the student who placed the order
     */
    public function student()
    {
        return $this-&gt;belongsTo(Student::class);
    }

    /**
     * Get the freelancer who placed the order
     */
    public function freelancer()
    {
        return $this-&gt;belongsTo(FreelancerApplication::class, 'freelancer_id');
    }

    /**
     * Get the client who placed the order
     */
    public function client()
    {
        return $this-&gt;belongsTo(ClientApplication::class, 'client_id');
    }

    /**
     * Scope to get orders by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query-&gt;where('status', $status);
    }

    /**
     * Scope to get pending orders
     */
    public function scopePending($query)
    {
        return $query-&gt;where('status', 'pending');
    }

    /**
     * Scope to get confirmed orders
     */
    public function scopeConfirmed($query)
    {
        return $query-&gt;where('status', 'confirmed');
    }

    /**
     * Scope to get completed orders
     */
    public function scopeCompleted($query)
    {
        return $query-&gt;where('status', 'completed');
    }

    /**
     * Scope to get paid orders
     */
    public function scopePaid($query)
    {
        return $query-&gt;where('payment_status', 'paid');
    }

    /**
     * Get status badge HTML
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' =&gt; '&lt;span class="badge badge-warning"&gt;Pending&lt;/span&gt;',
            'confirmed' =&gt; '&lt;span class="badge badge-info"&gt;Confirmed&lt;/span&gt;',
            'in_progress' =&gt; '&lt;span class="badge badge-primary"&gt;In Progress&lt;/span&gt;',
            'completed' =&gt; '&lt;span class="badge badge-success"&gt;Completed&lt;/span&gt;',
            'cancelled' =&gt; '&lt;span class="badge badge-danger"&gt;Cancelled&lt;/span&gt;',
            'refunded' =&gt; '&lt;span class="badge badge-secondary"&gt;Refunded&lt;/span&gt;'
        ];

        return $badges[$this-&gt;status] ?? '&lt;span class="badge badge-light"&gt;Unknown&lt;/span&gt;';
    }

    /**
     * Get payment status badge HTML
     */
    public function getPaymentStatusBadgeAttribute()
    {
        $badges = [
            'pending' =&gt; '&lt;span class="badge badge-warning"&gt;Payment Pending&lt;/span&gt;',
            'paid' =&gt; '&lt;span class="badge badge-success"&gt;Paid&lt;/span&gt;',
            'failed' =&gt; '&lt;span class="badge badge-danger"&gt;Payment Failed&lt;/span&gt;',
            'refunded' =&gt; '&lt;span class="badge badge-secondary"&gt;Refunded&lt;/span&gt;'
        ];

        return $badges[$this-&gt;payment_status] ?? '&lt;span class="badge badge-light"&gt;Unknown&lt;/span&gt;';
    }

    /**
     * Get formatted total amount
     */
    public function getFormattedTotalAttribute()
    {
        return $this-&gt;currency . ' ' . number_format($this-&gt;total_amount, 2);
    }

    /**
     * Get customer type
     */
    public function getCustomerTypeAttribute()
    {
        if ($this-&gt;user_id) return 'User';
        if ($this-&gt;student_id) return 'Student';
        if ($this-&gt;freelancer_id) return 'Freelancer';
        if ($this-&gt;client_id) return 'Client';
        return 'Guest';
    }

    /**
     * Get customer model
     */
    public function getCustomerAttribute()
    {
        if ($this-&gt;user_id) return $this-&gt;user;
        if ($this-&gt;student_id) return $this-&gt;student;
        if ($this-&gt;freelancer_id) return $this-&gt;freelancer;
        if ($this-&gt;client_id) return $this-&gt;client;
        return null;
    }

    /**
     * Generate unique order number
     */
    public static function generateOrderNumber()
    {
        $prefix = 'SRV';
        $timestamp = now()-&gt;format('YmdHis');
        $random = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 4);
        
        return $prefix . '-' . $timestamp . '-' . $random;
    }

    /**
     * Calculate savings amount
     */
    public function getSavingsAmountAttribute()
    {
        return $this-&gt;discount_amount;
    }

    /**
     * Check if order can be cancelled
     */
    public function canBeCancelled()
    {
        return in_array($this-&gt;status, ['pending', 'confirmed']);
    }

    /**
     * Check if order can be refunded
     */
    public function canBeRefunded()
    {
        return $this-&gt;payment_status === 'paid' &amp;&amp; in_array($this-&gt;status, ['confirmed', 'in_progress']);
    }
}
