<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avaliacao extends Model
{


    // Nome da tabela no banco de dados
    protected $table = 'Avaliacao';
    protected $primaryKey = 'id_avaliacao';

    // Atributos que podem ser preenchidos
    protected $fillable = [
        'nota',
        'id_preco', // Mudança para associar avaliação ao preço
        'id_usuario',
        'id_loja',
    ];

    // Definindo os tipos de dados das colunas
    protected $casts = [
        'nota' => 'integer',
        'id_preco' => 'integer', // Agora temos o id_preco
        'id_usuario' => 'integer',
        'id_loja' => 'integer',
    ];

    // Relacionamento com o Preço
    public function preco()
    {
        return $this->belongsTo(Preco::class, 'id_preco'); // Relacionamento com o Preço
    }

    // Relacionamento com o Usuário
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    // Relacionamento com a Loja
    public function loja()
    {
        return $this->belongsTo(Loja::class, 'id_loja');
    }

    // Média das avaliações para um preço específico
    public static function mediaPorPreco($idPreco)
    {
        $media = self::where('id_preco', $idPreco)->avg('nota');
        return $media ?? 0;
    }

    // Contagem de avaliações para um preço específico
    public static function quantidadePorPreco($idPreco)
    {
        $total = self::where('id_preco', $idPreco)->count();
        return $total ?? 0;
    }
}
