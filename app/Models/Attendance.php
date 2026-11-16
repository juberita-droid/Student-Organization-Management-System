<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    /**
     * The database table is named "attendance".
     */
    protected $table = 'attendance';

    protected $fillable = [
        'member_id',
        'activity_id',
        'status',
        'check_in',
        'check_out',
    ];

    /**
     * Attendance belongs to one member.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Attendance belongs to one activity.
     */
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}