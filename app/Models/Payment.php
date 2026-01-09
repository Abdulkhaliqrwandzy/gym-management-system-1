<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'membership_id',
        'amount',
        'payment_method',
        'transaction_id',
        'status',
        'notes',
        'payment_details'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_details' => 'array',
    ];

    // Relationships
    public function membership()
    {
        return $this->belongsTo(Membership::class);
    }

    // Mark payment as completed
    public function markCompleted()
    {
        $this->status = 'completed';
        $this->membership->payment_confirmed = true;
        $this->membership->status = 'active';
        $this->membership->save();
        $this->save();
    }

    // Mark payment as failed
    public function markFailed()
    {
        $this->status = 'failed';
        $this->save();
    }
}
