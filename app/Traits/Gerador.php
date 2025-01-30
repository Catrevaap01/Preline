<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait Gerador
{
    public static function gerarCodigo($model, $codigo_model, $prefix): string
    {
        do {
            $codigo = $prefix . rand(10, 99) . Str::lower(Str::random(3)). rand(100, 999) . Str::lower(Str::random(2)); ;
        }while ($model::where($codigo_model, $codigo)->exists());

        return $codigo;
    }
}
