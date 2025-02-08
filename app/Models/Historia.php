<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historia extends Model
{

    // Definindo a tabela
    protected $table = 'historia';
    protected $primaryKey = 'id_historia';

    // Definindo os campos que podem ser preenchidos (mass assignment)
    protected $fillable = ['id_preco', 'preco'];

    // Desabilitar timestamps automáticos se a tabela não tiver 'created_at' e 'updated_at'
    public $timestamps = true;

    // Relacionamento com o modelo Preco
    public function preco()
    {
        return $this->belongsTo(Preco::class, 'id_preco');
    }
}
