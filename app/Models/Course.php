<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class Course extends Eloquent
{
    protected $fillable = ['name', 'code', 'description', 'credit_hours', 'semester', 'instructor_name', 'max_students', 'status', 'department', 'prerequisites'];
}
