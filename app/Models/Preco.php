<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Gerador;

class Preco extends Model
{
    use Gerador;

        protected $table = 'preco';
        protected $primaryKey = 'id_preco';

        protected $fillable = [
            'codigo_preco',
            'preco',
            'quantidade_estoque',
            'disponibilidade',
            'descricao',
            'id_produto',
            'id_loja'
        ];


        protected static function booted()
        {
            static::updating(function ($preco) {
                // Criar um novo histórico com o preço antigo antes da atualização
                Historia::create([
                    'id_preco' => $preco->id_preco,
                    'preco' => $preco->getOriginal('preco'), // Valor original antes da atualização
                ]);
            });
        }

        // Relacionamento com o produto
        public function produto()
        {
            return $this->belongsTo(Produto::class, 'id_produto', 'id_produto');
        }

        // Relacionamento com a loja
        public function loja()
        {
            return $this->belongsTo(Loja::class, 'id_loja', 'id_loja');
        }

        // Relacionamento com as avaliações
        public function avaliacoes()
        {
            return $this->hasMany(Avaliacao::class, 'id_preco');
        }

}
