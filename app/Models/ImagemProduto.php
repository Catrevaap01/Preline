<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImagemProduto extends Model
{
    use HasFactory;

    protected $table = 'imagem_produto';
    protected $primaryKey = 'id_imagem';

    protected $fillable = [
        'imagem',
        'id_produto',
        'id_loja'
    ];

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
}
