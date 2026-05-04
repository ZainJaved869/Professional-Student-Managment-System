<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class Student extends Eloquent
{
    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'course_id',
        'class_id',
        'section',
        'roll_number',
        'admission_date',
        'father_name',
        'mother_name',
        'guardian_phone',
        'profile_image',
        'status',
    ];

    public function getNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
