<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Exibe a tela de registro.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Registra um novo usuário e realiza o login.
     */
    public function store(Request $request)
    {
        // Validação dos dados de registro
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'n_bi' => ['required', 'string', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:conta_usuario,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        // Criação do usuário
        $user = User::create([
            'codigo_usuario' => User::gerarCodigo(User::class, 'codigo_usuario', 'US'), // Gerar o código automaticamente
            'nome' => $validated['nome'],
            'n_bi' => $validated['n_bi'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Criptografar a senha
            'status' => true, // Usuário ativo por padrão
        ]);

        // Logar o usuário automaticamente
        Auth::login($user);

        // Redirecionar para o dashboard após o login
        return redirect('/dashboard');
    }
}
