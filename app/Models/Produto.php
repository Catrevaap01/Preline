<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $table = 'produto';
    protected $primaryKey = 'id_produto';
    protected $fillable = ['nome', 'id_categoria'];

    // Relacionamento com a categoria
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    // Relacionamento com a loja
    public function loja()
    {
        return $this->belongsTo(Loja::class, 'id_loja', 'id_loja');
    }

    // Relacionamento com os preços
    public function precos()
    {
        return $this->hasMany(Preco::class, 'id_produto', 'id_produto');
    }

    // Relacionamento com as imagens (assumido)
    public function imagens()
    {
        return $this->hasMany(ImagemProduto::class, 'id_produto', 'id_produto');
    }

    public function favoritos(){
        return $this->hasMany(Favorito::class, 'id_produto');
    }

    public function notificacoes(){
        return $this->hasMany(Notificacao::class, 'id_produto');
    }
}
