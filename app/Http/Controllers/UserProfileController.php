<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserProfileController extends Controller
{
    public function show()
    {
        return view('pages.user-profile');
    }

    public function update(Request $request)
    {
        $request->validate([
            'nome' => ['required','max:255', 'min:2'],
            'email' => ['required', 'email', 'max:255',  Rule::unique('conta_usuario')->ignore(auth()->user()->id),],
            'n_bi' => ['max:100'],
        ]);

        auth()->user()->update([
            'nome' => $request->get('nome'),
            'email' => $request->get('email'),
            'imagem_perfil' => $request->get('imagem_perfi'),
            'n_bi' => $request->get('n_bi')
        ]);
        return back()->with('succes', 'Perfil atualizado com sucesso');
    }
}
