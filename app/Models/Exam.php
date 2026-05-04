<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class Exam extends Eloquent
{
    protected $fillable = ['name', 'course_id', 'exam_type', 'date', 'time', 'location', 'total_marks', 'passing_marks', 'duration', 'status'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
