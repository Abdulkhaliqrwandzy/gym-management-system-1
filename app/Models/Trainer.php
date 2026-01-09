<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trainer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'specialty',
        'experience_years',
        'bio',
        'certifications',
        'image',
        'is_active'
    ];

    protected $casts = [
        'certifications' => 'array',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function activeCourses()
    {
        return $this->courses()->where('is_active', true);
    }

    // Get active members count
    public function getActiveMembersCountAttribute()
    {
        return $this->users()->where('is_active', true)->count();
    }

    // Get full schedule
    public function getScheduleAttribute()
    {
        return Schedule::whereIn('course_id', $this->courses()->pluck('id'))
            ->where('is_active', true)
            ->with('course')
            ->get();
    }
}
