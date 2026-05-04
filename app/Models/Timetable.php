<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class Timetable extends Eloquent
{
    protected $fillable = ['course_id', 'teacher_id', 'day', 'time', 'room', 'semester', 'section', 'notes', 'status'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
