<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacao extends Model
{
    protected $table = 'notificacao';
    protected $primaryKey = 'id_notificacao';

    protected $fillable = [
        'id_produto',
        'id_usuario'
    ];

    public function usuarios(){
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function produtos(){
        return $this->belongsTo(Produto::class,'id_produto');
    }
}
