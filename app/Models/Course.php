<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'weight',
        'phone_number',
        'trainer_id',
        'max_members',
        'price_per_session',
        'difficulty_level',
        'image',
        'is_active',
        'current_members'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_per_session' => 'decimal:2',
        'weight' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $course): void {
            if (!filled($course->slug) && filled($course->name)) {
                $course->slug = static::generateUniqueSlug($course->name);
            }

            if ($course->description === null) {
                $course->description = '';
            }
        });

        static::updating(function (self $course): void {
            if (!filled($course->slug) && filled($course->name)) {
                $course->slug = static::generateUniqueSlug($course->name, $course->id);
            }

            if ($course->description === null) {
                $course->description = '';
            }
        });
    }

    protected static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'course';
        }

        $slug = $base;
        $suffix = 1;

        while (static::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $suffix++;
            $slug = $base . '-' . $suffix;
        }

        return $slug;
    }

    public function getCapacityAttribute(): ?int
    {
        return $this->max_members;
    }

    public function getPriceAttribute(): mixed
    {
        return $this->price_per_session;
    }

    public function getDurationMinutesAttribute(): ?int
    {
        $schedule = $this->schedules()
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->first();

        if (!$schedule) {
            return null;
        }

        $start = \Carbon\Carbon::createFromFormat('H:i:s', (string) $schedule->start_time);
        $end = \Carbon\Carbon::createFromFormat('H:i:s', (string) $schedule->end_time);

        if ($end->lessThanOrEqualTo($start)) {
            $end->addDay();
        }

        return $start->diffInMinutes($end);
    }

    // Relationships
    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function activeEnrollments()
    {
        return $this->enrollments()->where('status', 'active');
    }

    // Check if course has available slots
    public function getAvailableSlotsAttribute()
    {
        return max(0, $this->max_members - $this->current_members);
    }

    // Check if course is full
    public function getIsFullAttribute()
    {
        return $this->current_members >= $this->max_members;
    }

    // Get active schedule
    public function getActiveScheduleAttribute()
    {
        return $this->schedules()->where('is_active', true)->get();
    }
}
