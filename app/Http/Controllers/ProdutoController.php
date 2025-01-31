<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index()
    {
        return view('produto.index');
    }

    /*public function info()
    {
        return view('produto.info');
    }*/

    public function info(Request $request)
    {
        // Lógica para determinar se é a "info" ou outra funcionalidade
        if ($request->has('info')) {
            return view('produto.info');
        }

        // Caso contrário, exibe a página principal do produto
        return $this->index();
    }
}
