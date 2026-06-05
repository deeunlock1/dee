<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Activity;

class WorkHour extends Model
{
    use HasFactory;

    protected $table = 'work_hours';

    protected $fillable = [
        'user_id',
        'scholarship_id',
        'activity_id',
        'hours',
        'description',
        'status',
        'reject_reason',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    // นักศึกษาเจ้าของชั่วโมง
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ทุนที่เกี่ยวข้อง
    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }

    // กิจกรรมที่เข้าร่วม
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    // เอกสารแนบ
    public function documents()
    {
        return $this->hasMany(WorkDocument::class);
    }
}