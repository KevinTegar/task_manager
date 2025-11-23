<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskFile extends Model
{
    use HasFactory;
    
    protected $table = 'task_files';
    protected $primaryKey = 'file_id';
    public $timestamps = true;
    
    protected $fillable = [
        'task_id',
        'uploaded_by',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'description'
    ];
    
    protected $casts = [
        'file_size' => 'integer',
    ];
    
    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id', 'task_id');
    }
    
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'id');
    }
    
    /**
     * Get human readable file size
     */
    public function getFormattedSizeAttribute()
    {
        if ($this->file_size < 1024) {
            return $this->file_size . ' B';
        } elseif ($this->file_size < 1048576) {
            return round($this->file_size / 1024, 2) . ' KB';
        } elseif ($this->file_size < 1073741824) {
            return round($this->file_size / 1048576, 2) . ' MB';
        } else {
            return round($this->file_size / 1073741824, 2) . ' GB';
        }
    }
}
