<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTimetable extends Model
{
   protected $fillable = [
    'user_id', 
    'subject_id', 
    'day_id', 
    'hall_id', 
    'lecturer_group_id', 
    'time_from', 
    'time_to'
];
}
