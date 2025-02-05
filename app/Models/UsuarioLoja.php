<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;

class UsuarioLoja extends Model
{
    use HasFactory;

    // Definindo a tabela associada a este model
    protected $table = 'usuario_loja';
    protected $key = 'id_usuario';

    // Campos preenchíveis
    protected $fillable = [
        'id_usuario',
        'id_loja',
        'nivel_acesso'
    ];

    // Relacionamento com a tabela de ContaUsuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    // Relacionamento com a tabela de Loja
    public function loja()
    {
        return $this->belongsTo(Loja::class, 'id_loja');
    }
}

