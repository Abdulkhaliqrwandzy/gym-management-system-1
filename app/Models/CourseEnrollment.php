<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseEnrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'course_id',
        'enrollment_date',
        'status'
    ];

    protected $casts = [
        'enrollment_date' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Update course member count
    protected static function boot()
    {
        parent::boot();

        static::created(function ($enrollment) {
            if ($enrollment->status === 'active') {
                $enrollment->course->increment('current_members');
            }
        });

        static::updated(function ($enrollment) {
            if ($enrollment->isDirty('status')) {
                if ($enrollment->status === 'active') {
                    $enrollment->course->increment('current_members');
                } elseif ($enrollment->getOriginal('status') === 'active') {
                    $enrollment->course->decrement('current_members');
                }
            }
        });

        static::deleted(function ($enrollment) {
            if ($enrollment->status === 'active') {
                $enrollment->course->decrement('current_members');
            }
        });
    }
}
