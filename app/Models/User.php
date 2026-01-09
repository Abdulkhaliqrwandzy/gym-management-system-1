<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'height',
        'weight',
        'join_date',
        'trainer_id',
        'subscription_plan_id',
        'address',
        'date_of_birth',
        'gender',
        'emergency_contact',
        'medical_notes',
        'is_active',
        'failed_login_attempts',
        'last_login_at',
        'account_locked_until'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'join_date' => 'date',
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'account_locked_until' => 'datetime',
        'height' => 'decimal:2',
        'weight' => 'decimal:2',
    ];

    // Automatically hash password
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::needsRehash($value) ? Hash::make($value) : $value;
    }

    // Relationships
    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function subscriptionPlan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function activeMembership()
    {
        return $this->hasOne(Membership::class)
            ->where('status', 'active')
            ->where('end_date', '>=', now())
            ->latest();
    }

    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function activeEnrollments()
    {
        return $this->enrollments()->where('status', 'active');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function todayAttendance()
    {
        return $this->attendances()->whereDate('attendance_date', today());
    }

    // Security methods
    public function incrementFailedLoginAttempts()
    {
        $this->failed_login_attempts += 1;

        if ($this->failed_login_attempts >= 5) {
            $this->account_locked_until = now()->addMinutes(30);
        }

        $this->save();
    }

    public function resetFailedLoginAttempts()
    {
        $this->failed_login_attempts = 0;
        $this->account_locked_until = null;
        $this->save();
    }

    public function isAccountLocked()
    {
        return $this->account_locked_until && $this->account_locked_until->isFuture();
    }

    public function recordLogin()
    {
        $this->last_login_at = now();
        $this->save();
    }

    // Check admin count
    public static function getAdminCount()
    {
        return self::whereHas('roles', function ($query) {
            $query->where('name', 'admin');
        })->count();
    }

    public static function canCreateAdmin()
    {
        return self::getAdminCount() < 3;
    }

    // Check if user can be deleted
    public function canBeDeleted()
    {
        return $this->memberships()->count() === 0 &&
               $this->enrollments()->count() === 0 &&
               $this->attendances()->count() === 0;
    }
}
