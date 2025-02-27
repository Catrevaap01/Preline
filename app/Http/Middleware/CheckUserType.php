<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Admin;
use App\Models\UsuarioLoja;

class CheckUserType
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $type
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, $type): Response
    {
        $user = $request->user(); // Obtém o usuário autenticado

        // Verifica o tipo de usuário
        if ($user->tipo_usuario !== $type) {
            return redirect('/')->with('error', 'Acesso negado!');  // Se o tipo de usuário não corresponder ao role, nega acesso
        }

        // Se for um 'admin', verifica a tabela 'admin'
        if ($user->tipo_usuario === 'admin') {
            $admin = Admin::where('id_usuario', $user->id_usuario)->first();

            //dd( $admin);

            if ($admin && $admin->nivel_acesso >= 1) {
                return $next($request); // Se for um admin, libera o acesso
            }
        }

        // Se for um 'gestor', verifica a tabela 'usuario_loja' para o nível de acesso da loja
        if ($user->tipo_usuario === 'gestor') {
            $usuarioLoja = UsuarioLoja::where('id_usuario', $user->id_usuario)->first();

            session(['id_loja' => $usuarioLoja->id_loja]);
            //dd(session('id_loja'));

            if ($usuarioLoja && $usuarioLoja->nivel_acesso == 0) {
                return $next($request); // Se o gestor tiver o nível de acesso adequado para a loja
            }
        }

        // Se for 'user', verifica se tem acesso para usuários comuns
        if ($user->tipo_usuario === 'user') {
            return $next($request);  // Usuários comuns têm acesso básico
        }

        return redirect('/')->with('error', 'Acesso negado!');
    }
}
