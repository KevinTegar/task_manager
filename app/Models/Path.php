<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Path extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'idpath';
    protected $table = 'path';
    
    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'path_has_tasks', 'path_idpath', 'tasks_task_id', 'idpath', 'task_id')
                    ->withPivot('no_urut')
                    ->orderBy('path_has_tasks.no_urut');
    }
}
