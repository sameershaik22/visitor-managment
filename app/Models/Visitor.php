<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $fillable = [
        'visitor_name',
        'meet_person_name',
        'department',
        'in_time',
        'status'
    ];
}