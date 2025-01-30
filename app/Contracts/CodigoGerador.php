<?php

namespace App\Contracts;

interface CodigoGerador
{
    public static function gerarCodigo(object $model, string $codigo_model, string $prefix): string;
}
