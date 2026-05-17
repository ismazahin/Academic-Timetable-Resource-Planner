<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hall extends Model
{
    use HasFactory;

    // Allow these columns to be saved via the form
    protected $fillable = [
        'lecture_hall_name',
        'lecture_hall_place',
    ];
}