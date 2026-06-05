<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'work_hour_id',
        'file_path',
        'original_name',
    ];

    public function workHour()
    {
        return $this->belongsTo(WorkHour::class);
    }
}
