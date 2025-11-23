<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id', 'nama_task', 'deskripsi', 'assigned_to', 'deadline', 'status',
        'is_important', 'prioritas', // prioritas akan diisi setelah CPM PERT
        'approval_status', 'approved_by', 'approved_at', 'approval_notes',
        // CPM PERT fields (akan diisi setelah perhitungan)
        'LS', 'ES', 'LF', 'EF', 'slack',
        // Timing fields
        'start_time', 'end_time', 'actual_start_time', 'actual_end_time'
    ];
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
    
    public function files()
    {
        return $this->hasMany(TaskFile::class, 'task_id', 'task_id');
    }
    
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }
    
    // PERT Estimate (one-to-one)
    public function pertEstimate()
    {
        return $this->hasOne(PertEstimate::class, 'tasks_id', 'task_id');
    }
    
    // Paths (many-to-many via path_has_tasks)
    public function paths()
    {
        return $this->belongsToMany(Path::class, 'path_has_tasks', 'tasks_task_id', 'path_idpath', 'task_id', 'idpath')
                    ->withPivot('no_urut')
                    ->orderBy('path_has_tasks.no_urut');
    }
    
    // Predecessors (tasks that must be completed before this task)
    public function predecessors()
    {
        return $this->belongsToMany(Task::class, 'predecesor', 'task_id', 'predecesor_id', 'task_id', 'task_id')
                    ->withPivot('no_urut')
                    ->orderBy('predecesor.no_urut');
    }
    
    // Successors (tasks that depend on this task)
    public function successors()
    {
        return $this->belongsToMany(Task::class, 'predecesor', 'predecesor_id', 'task_id', 'task_id', 'task_id')
                    ->withPivot('no_urut')
                    ->orderBy('predecesor.no_urut');
    }
    
    protected $casts = [
        'is_important' => 'boolean',
        'approved_at' => 'datetime',
        'deadline' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'actual_start_time' => 'datetime',
        'actual_end_time' => 'datetime',
    ];
}
