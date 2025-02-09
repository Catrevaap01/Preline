<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorito extends Model
{
    protected $table = 'favorito';
    protected $primaryKey = 'id_favorito';

    protected $fillable = [
        'id_produto',
        'id_usuario'
    ];

    public function produtos() {
        return $this->belongsTo(Produto::class,'id_produto');
    }
    public function usuarios(){
        return $this->belongsTo(User::class,'id_usuario');
    }
}
