<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = ['project_id', 'nama_task', 'deskripsi', 'assigned_to', 'task_priority', 'deadline', 'prioritas', 'status'];
    protected $table = 'tasks';
    protected $primaryKey = 'task_id';
    public $timestamps = true;
    
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }
    
    public function comments()
    {
        return $this->hasMany(Comment::class, 'task_id', 'task_id');
    }
    
    public function timeTracking()
    {
        return $this->hasMany(TimeTracking::class, 'task_id', 'task_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
