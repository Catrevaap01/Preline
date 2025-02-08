<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Gerador;

class Promocao extends Model
{
    use Gerador;
    protected $table = 'promocao';
    protected $primaryKey = 'id_promocao';
    protected $fillable = ['data_inicio', 'data_fim', 'id_preco','codigo_promocao','novo_preco', 'antigo_preco', 'quantidade','descricao'];

    // Relacionamento com o produto
    public function produto()
    {
        return $this->belongsTo(Preco::class, 'id_preco', 'id_preco');
    }
}
