<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'attendance_date',

        'check_in_time',
        'check_in_latitude',
        'check_in_longitude',
        'check_in_selfie',

        'check_out_time',
        'check_out_latitude',
        'check_out_longitude',
        'check_out_selfie',

        'status',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}