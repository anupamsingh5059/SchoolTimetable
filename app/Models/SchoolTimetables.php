<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolTimetables extends Model
{
    //

    protected $table = 'school_timetables';
    protected $fillable = [
        'grade',
        'day',
        'period_1',
        'period_2',
        'period_3',
        'period_4',
        'period_5',
        'period_6',
        'period_7',
    ];
}
