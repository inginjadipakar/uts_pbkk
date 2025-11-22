<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'makhraj_score',
        'tajwid_score',
        'kelancaran_score',
        'notes',
    ];
}
