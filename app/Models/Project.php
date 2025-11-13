<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $table = 'projects';
    protected $primaryKey = 'project_id';
    public $timestamps = false;
    protected $fillable = ['nama_proyek', 'deskripsi', 'tanggal_mulai', 'tanggal_selesai', 'status'];
    
    public function tasks()
    {
        return $this->hasMany(Task::class, 'project_id', 'project_id');
    }
    
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'project_id', 'project_id');
    }
}
