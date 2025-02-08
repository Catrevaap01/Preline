<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Avaliacao;
use App\Models\Preco;
use Illuminate\Support\Facades\Auth;

class AvaliacaoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');  // Garantir que o usuário esteja autenticado
    }

    public function avaliarPreco(Request $request)
    {
        // Validação dos dados recebidos
        $request->validate([
            'preco_id' => 'required|exists:precos,id',
            'rating' => 'required|integer|between:1,5',
        ]);

        // Criar nova avaliação
        $avaliacao = new Avaliacao();
        $avaliacao->nota = $request->rating;
        $avaliacao->preco_id = $request->preco_id;
        $avaliacao->id_usuario = Auth::id();  // Usuário autenticado
        $avaliacao->id_loja = Preco::find($request->preco_id)->id_loja;  // Atribuindo a loja com base no preço
        $avaliacao->save();

        // Calcular a média de avaliações para este preço
        $avg_rating = Avaliacao::where('preco_id', $request->preco_id)->avg('nota');

        // Retornar a média de avaliações como resposta
        return response()->json(['avg_rating' => number_format($avg_rating, 1)]);
    }
}
