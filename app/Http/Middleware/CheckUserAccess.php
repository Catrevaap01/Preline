<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UsuarioLoja;
use App\Models\User;

class CheckUserAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $type
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $type = null)
    {
        // Verifica se o usuário está autenticado
        if (auth()->check()) {
            $user = auth()->user();

            // Verifica se o usuário é admin
            if ($user->tipo_usuario === 'admin') {
                return $next($request);
            }

            // Caso o tipo de usuário seja 'loja', verificar se ele tem permissão para acessar a loja
            if ($user->tipo_usuario === 'user' || $user->tipo_usuario === 'gestor') {
                $storeId = $request->route('storeId'); // Assume que você está passando o id_da_loja na URL

                // Verifica se o usuário tem acesso à loja (tabela usuario_loja)
                $userStore = UsuarioLoja::where('id_usuario', $user->id_usuario)
                    ->where('id_loja', $storeId)
                    ->first();

                if ($userStore && $userStore->nivel_acesso >= 1) { // Verifica se o nível de acesso é suficiente
                    return $next($request);
                }
            }

            // Se o tipo de usuário não for 'admin' ou não tiver acesso à loja, negamos o acesso
            return redirect()->route('home')->with('error', 'Você não tem permissão para acessar essa loja.');
        }

        return redirect()->route('login')->with('error', 'Por favor, faça login para acessar a loja.');
    }
}

