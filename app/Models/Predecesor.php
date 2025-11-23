<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Predecesor extends Model
{
    use HasFactory;
    
    protected $table = 'predecesor';
    protected $primaryKey = ['task_id', 'predecesor_id'];
    public $incrementing = false;
    protected $fillable = ['task_id', 'predecesor_id', 'no_urut'];
    
    // Task yang bergantung (dependent task)
    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id', 'task_id');
    }
    
    // Task yang harus selesai dulu (predecessor)
    public function predecessorTask()
    {
        return $this->belongsTo(Task::class, 'predecesor_id', 'task_id');
    }
}
