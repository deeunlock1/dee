<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $fillable = [
        'name',
        'provider_name',
        'contact_info',
        'description',
        'qualification',
        'type',
        'amount',
        'quota',
        'required_hours',
        'remark',
        'open_date',
        'close_date',
        'hours_deadline',
        'status',
        'created_by',
        'updated_by',
        'activity_hours_note',
        'activity_evidence_note',
    ];


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function applications()
    {
        return $this->hasMany(ScholarshipApplication::class);
    }
}

