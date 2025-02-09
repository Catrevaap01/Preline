<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'nivel_acesso',
        'id_usuario'
    ];

    public function admins(){
        return $this->belongsTo(Admin::class, 'id_usuario');
    }
}
