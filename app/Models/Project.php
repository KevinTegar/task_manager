<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $table = 'projects';
    protected $primaryKey = 'project_id';
    public $timestamps = true;
    protected $fillable = ['nama_proyek', 'deskripsi', 'tanggal_mulai', 'tanggal_selesai', 'status', 'clients_client_id'];
    
    public function tasks()
    {
        return $this->hasMany(Task::class, 'project_id', 'project_id');
    }
    
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'project_id', 'project_id');
    }
    
    public function reports()
    {
        return $this->hasMany(Report::class, 'project_id', 'project_id');
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'clients_client_id', 'client_id');
    }
}
