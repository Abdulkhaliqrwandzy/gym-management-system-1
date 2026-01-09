<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Membership extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'subscription_plan_id',
        'start_date',
        'end_date',
        'total_price',
        'status',
        'payment_method',
        'payment_confirmed',
        'transaction_id',
        'notes'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_price' => 'decimal:2',
        'payment_confirmed' => 'boolean',
    ];

    // Automatically calculate end date
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($membership) {
            if (!$membership->end_date && $membership->subscriptionPlan) {
                $membership->end_date = Carbon::parse($membership->start_date)
                    ->addMonths($membership->subscriptionPlan->duration_months);
            }
        });

        // Auto-expire memberships
        static::saving(function ($membership) {
            if ($membership->end_date && $membership->end_date->isPast() && $membership->status === 'active') {
                $membership->status = 'expired';
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscriptionPlan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Calculate remaining days
    public function getRemainingDaysAttribute()
    {
        if (!$this->end_date) return 0;
        return max(0, now()->diffInDays($this->end_date, false));
    }

    // Check if membership is expired
    public function getIsExpiredAttribute()
    {
        return $this->end_date && $this->end_date->isPast();
    }

    // Check if membership is active
    public function getIsActiveAttribute()
    {
        return $this->status === 'active' && !$this->is_expired;
    }

    // Auto-expire old memberships
    public static function expireOldMemberships()
    {
        return self::where('status', 'active')
            ->where('end_date', '<', now())
            ->update(['status' => 'expired']);
    }

    // Check if payment is due
    public function getIsPaymentDueAttribute()
    {
        return !$this->payment_confirmed && $this->status === 'pending';
    }
}
