<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkReport extends Model
{
    protected $fillable = [
        'employee_id',
        'photo',
        'description',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function photos()
    {
        return $this->hasMany(WorkReportPhoto::class);
    }
}