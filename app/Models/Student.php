<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'student_code',
        'national_id',
        'birth_date',
        'phone',
        'address',
        'parent_name',
        'parent_phone',
        'family_income',
        'faculty',
        'major',
        'year',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
