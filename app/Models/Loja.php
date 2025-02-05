<?php

namespace App\Models;
use App\Traits\Gerador;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Contracts\CodigoGerador;
use Illuminate\Database\Eloquent\Model;

class Loja extends Model implements CodigoGerador
{
    use HasFactory, Gerador;

    protected $fillable = [
        'codigo_loja',
        'nome',
        'NIF',
        'status',
        'descricao',
        'imagem_perfil',
    ];
}


