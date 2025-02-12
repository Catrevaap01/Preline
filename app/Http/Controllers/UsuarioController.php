<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Favorito;
use App\Models\Notificacao;
use App\Models\Admin;
use App\Models\Produto;

class UsuarioController extends Controller
{
    public function addFavorito(Request $request)
    {
        try {
            $request->validate([
                'id_produto' => 'required|integer'
            ]);

            if (auth()->check()) {
                Favorito::create([
                    'id_produto' => $request->id_produto,
                    'id_usuario' => auth()->id()
                ]);

                return response()->json(['status' => true, 'message' => 'favorito criado com sucesso']);
            } else {
                return response()->json(['status' => false, 'message' => 'erro, precisa ser um usuario para adicionar favorito']);
            }

        } catch (\PDOException $e) {
            return response()->json(['status' => false, 'message' => 'erro, nao foi possivel criar favorito'.$e->getMessage()]);
        }
    }

    public function removeFavorito(Request $request){
        try{
            if(auth()->check()){
                $request->validate([
                'id_produto' => 'required|integer'
            ]);

            Favorito::where('id_produto', $request->id_produto)->where('id_usuario', auth()->id())->delete();

            return response()->json(['status' => true, 'message' => 'favorito removido com sucesso']);

        }else {
            return response()->json(['status' => false, 'message' => 'erro, precisa ser um usuario para remover favorito']);
        }

        }catch(\PDOException $e){
            $message = $e->getMessage();
            return response()->json(['status' => false, 'message' => "'erro, nao foi possivel remover favorito' $message"]);
        }
    }

    public function addAlerta(Request $request)
    {
        //dd('estou aqui');

        try {
            if (auth()->check()) {
                $request->validate([
                    'id_produto' => 'required|integer'
                ]);

                Notificacao::create([
                    'id_produto' => $request->id_produto,
                    'id_usuario' => auth()->id()
                ]);

                return response()->json(['status' => true, 'message' => 'alerta criado com sucesso']);
            } else {
                return response()->json(['status' => false, 'message' => 'erro, erro, precisa ser um usuario para adicionar alerta']);
            }
        } catch (\PDOException $e) {
            $message = $e->getMessage();
            return response()->json(['status' => false, 'message' => "'erro, nao foi possivel criar alerta' $message"]);
        }
    }

    public function removeAlerta(Request $request){
        try{
            if(auth()->check()){
                $request->validate([
                'id_produto' => 'required|integer'
            ]);

            Notificacao::where('id_produto', $request->id_produto)->where('id_usuario', auth()->id())->delete();
            return response()->json(['status' => true, 'message' => 'alerta removido com sucesso']);
        }else {
            return response()->json(['status' => false, 'message' => 'erro, precisa ser um usuario para remover alerta']);
        }

        }catch(\PDOException $e){
            $message = $e->getMessage();
            return response()->json(['status' => false, 'message' => "'erro, nao foi possivel remover alerta' $message"]);
        }
    }

    public function addAdmin(Request $request)
    {
        dd('estou aqui');
        try {
            $request->validate([
                'nivel_acesso' => 'required|integer',
                'id_usuario' => 'required|integer'
            ]);

            Admin::create([
                'nivel_acesso' => $request->nivel_acesso,
                'id_usuario' => $request->id_usuario
            ]);

            return response()->json(['status' => true, 'message' => 'admin criado com sucesso']);

        } catch (\PDOException $e) {
            return response()->json(['status' => false, 'message' => 'erro, nao foi possivel criar admin']);
        }
    }

    /** Esta função busca os produtos favoritos de um usuário específico.
     * Ela utiliza o ID do usuário para consultar o banco de dados e retornar uma lista de
     * produtos que foram marcados como favoritos pelo usuário.
    */
    public function buscarFavorito() {
        $favoritos = Produto::select(
            'produto.nome as produto_nome',
            'produto.id_produto',
            'preco.preco',
            'preco.id_preco',
            'categoria.categoria',
            'loja.nome as loja_nome',
            'avaliacao.id_usuario as id_avaliacao_user',
            'imagem_produto.imagem',
            'favorito.id_usuario as fav',
        )
        ->leftJoin('preco', 'preco.id_produto', '=', 'produto.id_produto')
        ->leftJoin('categoria', 'categoria.id_categoria', '=', 'produto.id_categoria')
        ->leftJoin('loja', 'loja.id_loja', '=', 'preco.id_loja')
        ->leftJoin('avaliacao', 'avaliacao.id_preco', '=', 'preco.id_preco')
        ->leftJoin('imagem_produto','imagem_produto.id_produto','=','produto.id_produto')
        ->leftJoin('favorito','favorito.id_produto','=','produto.id_produto')
        ->groupBy(
            'produto_nome',
            'produto.id_produto',
            'preco.preco',
            'preco.id_preco',
            'categoria.categoria',
            'loja_nome',
            'avaliacao.id_usuario',
            'imagem_produto.imagem',
            'fav'
        )
        ->where('favorito.id_usuario',auth()->id())
        ->orderBy('preco.preco', 'asc')
        ->limit(4)
        ->paginate(10);
        /*if (auth()->check()) {
            $favoritos = Produto::with('precos', 'favoritos')
                ->whereHas('favoritos', function ($query) {
                    $query->where('id_usuario', auth()->id());
                })->get();

                //dd($favoritos);
        } else {
            $favoritos = collect(); // ou [] para uma coleção vazia
        }*/
        return view('usuario.favorito', compact('favoritos'));
    }

    public function buscarAlerta() {
        $alertas = Produto::select(
            'produto.nome as produto_nome',
            'produto.id_produto',
            'preco.preco',
            'preco.id_preco',
            'categoria.categoria',
            'loja.nome as loja_nome',
            'avaliacao.id_usuario as id_avaliacao_user',
            'imagem_produto.imagem',
            'notificacao.id_usuario as alerta'
        )
        ->leftJoin('preco', 'preco.id_produto', '=', 'produto.id_produto')
        ->leftJoin('categoria', 'categoria.id_categoria', '=', 'produto.id_categoria')
        ->leftJoin('loja', 'loja.id_loja', '=', 'preco.id_loja')
        ->leftJoin('avaliacao', 'avaliacao.id_preco', '=', 'preco.id_preco')
        ->leftJoin('imagem_produto','imagem_produto.id_produto','=','produto.id_produto')
        ->leftJoin('notificacao','notificacao.id_produto','=','produto.id_produto')
        ->groupBy(
            'produto_nome',
            'produto.id_produto',
            'preco.preco',
            'preco.id_preco',
            'categoria.categoria',
            'loja_nome',
            'avaliacao.id_usuario',
            'imagem_produto.imagem',
            'alerta'
        )
        ->where('notificacao.id_usuario',auth()->id())
        ->orderBy('preco.preco', 'asc')
        ->limit(4)
        ->paginate(10);
        /*if (auth()->check()) {
            $favoritos = Produto::with('precos', 'favoritos')
                ->whereHas('favoritos', function ($query) {
                    $query->where('id_usuario', auth()->id());
                })->get();

                //dd($favoritos);
        } else {
            $favoritos = collect(); // ou [] para uma coleção vazia
        }*/
        return view('usuario.alerta', compact('alertas'));
    }

}
