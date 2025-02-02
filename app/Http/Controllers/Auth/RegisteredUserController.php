<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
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
            ]
        ]);

        $user = User::create([
            'codigo_usuario' => User::gerarCodigo(User::class, 'codigo_usuario','US'),
            'nome' => $request->nome,
            'n_bi' => $request->n_bi,
            'email' => $request->email,
            'status' => true,
            'password' => Hash::make($request->password)
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('profile', absolute: false));
    }
}
