<?php

namespace App\Http\Controllers\Loja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\Loja;
use App\Models\UsuarioLoja;
use App\Models\User;

class RegisterLojaController extends Controller
{
    public function create(){
        return view('lojas.auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        try{
            DB::beginTransaction();

            $request->validate([
                'nome' => ['required', 'string', 'max:255'],
                'n_bi' => ['required', 'string', 'max:20'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:conta_usuario,email'],
                'password' => ['required', 'confirmed',
                Rules\Password::defaults()
                ->min(8)
                ->letters()
                ->numbers()
                ->mixedCase()
                ->symbols()
                ->uncompromised()
            ],
            'nome_loja' => ['required', 'string', 'max:255'],
            'NIF'=> ['required', 'string', 'max:25'],
            'descricao_loja' => ['required', 'text', 'max:400'],
            'imagem_perfil_loja' => ['string', 'max:255'],
            ]);

            $user = User::create([
                'codigo_usuario' => User::gerarCodigo(User::class, 'codigo_usuario','US'),
                'nome' => $request->nome,
                'n_bi' => $request->n_bi,
                'email' => $request->email,
                'status' => true,
                'password' => Hash::make($request->password)
            ]);

            $loja = Loja::create([
                'codigo_loja' => Loja::gerarCodigo(Loja::class, 'codigo_loja','LJ'),
                'nome' => $request->nome_loja,
                'NIF' => $request->NIF,
                'descricao' => $request->descricao_loja,
                'status' => true,
            ]);

            UsuarioLoja::create([
                'nivel_acesso' => 0,
                'id_loja' => $loja->id_loja,
                'id_usuario' => $user->id_usuario
            ]);

            DB::commit();

            event(new Registered($user));

            Auth::login($user);

            //return response()->json(['message' => 'Loja e usuário cadastrados com sucesso.']);

            return redirect(route('loja.painel', absolute: false));

        }catch(\Exception $e){
            DB::rollBack();
            //return response()->json(['error' => 'Falha ao cadastrar loja e/ou usuário.', 'details' => $e->getMessage()], 500);
            return redirect(route('home', absolute: false));
        }
        }
}
