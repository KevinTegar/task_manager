<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PertEstimate extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'pert_id';
    protected $fillable = ['optimistic', 'most_likely', 'pessimistic', 'expected_time', 'tasks_id'];
    
    public function task()
    {
        return $this->belongsTo(Task::class, 'tasks_id', 'task_id');
    }
}
