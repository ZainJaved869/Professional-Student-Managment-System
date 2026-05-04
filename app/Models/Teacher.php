<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class Teacher extends Eloquent
{
    protected $fillable = ['first_name', 'last_name', 'email', 'phone', 'department', 'subject_specialization', 'qualification', 'employment_status', 'hire_date', 'bio', 'avatar'];

    public function getNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
