<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'schedule_id',
        'attendance_date',
        'check_in',
        'check_out',
        'present',
        'status',
        'notes'
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'present' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    // Mark attendance
    public function markPresent()
    {
        $this->present = true;
        $this->status = 'present';
        $this->check_in = now()->format('H:i:s');
        $this->save();
    }

    public function markAbsent()
    {
        $this->present = false;
        $this->status = 'absent';
        $this->save();
    }

    // Check out
    public function checkOut()
    {
        $this->check_out = now()->format('H:i:s');

        // Calculate if late check-out
        if ($this->schedule) {
            $checkOutTime = \Carbon\Carbon::parse($this->check_out);
            $scheduleEnd = \Carbon\Carbon::parse($this->schedule->end_time);
            if ($checkOutTime->gt($scheduleEnd)) {
                $this->status = 'late';
            }
        }

        $this->save();
    }
}
