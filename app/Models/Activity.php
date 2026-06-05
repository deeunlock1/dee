<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'scholarship_id',
        'name',
        'organizer',
        'description',
        'contact_info',
        'required_hours',
        'created_by',
        'updated_by',
    ];

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }

    public function workHours()
    {
        return $this->hasMany(WorkHour::class);
    }
}
