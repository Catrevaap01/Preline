<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Favorito;
use App\Models\Notificacao;
use App\Models\Admin;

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
}
