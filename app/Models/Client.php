<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'client_id';
    protected $fillable = ['nama_client', 'perusahaan', 'kontak', 'email'];
    
    public function projects()
    {
        return $this->hasMany(Project::class, 'clients_client_id', 'client_id');
    }
}
