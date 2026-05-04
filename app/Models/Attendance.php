<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class Attendance extends Eloquent
{
    protected $fillable = [
        'attendance_id',
        'student_id',
        'date',
        'status',
        'check_in_time',
        'check_out_time',
        'late_minutes',
        'early_leave_minutes',
        'remarks',
        'is_holiday'
    ];

    protected $casts = [
        'is_holiday' => 'boolean',
        'date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
