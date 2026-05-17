<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    // Berfungsi sama macam protected $fillable dalam User.php
    protected $fillable = [
        'code',
        'name',
        'description',
    ];
}