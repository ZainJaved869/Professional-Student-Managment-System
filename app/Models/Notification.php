<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class Notification extends Eloquent
{
    protected $fillable = ['user_id', 'message'];
}
