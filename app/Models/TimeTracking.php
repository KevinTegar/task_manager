<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeTracking extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'task_id', 'start_time', 'end_time', 'duration', 'actual_start_time', 'actual_end_time'];
    protected $table = 'timetracking';
    protected $primaryKey = 'tracking_id';
    public $timestamps = true;
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
    
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'actual_start_time' => 'datetime',
        'actual_end_time' => 'datetime',
    ];
}
