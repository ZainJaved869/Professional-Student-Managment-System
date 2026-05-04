<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class Grade extends Eloquent
{
    protected $fillable = ['student_id', 'course_id', 'subject', 'marks', 'total_marks', 'percentage', 'grade', 'date', 'semester', 'remarks'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
