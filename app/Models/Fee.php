<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class Fee extends Eloquent
{
    protected $fillable = ['student_id', 'fee_type', 'amount', 'due_date', 'payment_date', 'transaction_id', 'payment_method', 'status', 'semester', 'remarks'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
