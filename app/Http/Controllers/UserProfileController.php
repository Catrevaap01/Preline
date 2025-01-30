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
        $attributes = $request->validate([
            'nome' => ['required','max:255', 'min:2'],
            'codigo_usuario' => ['max:100'],
            'email' => ['required', 'email', 'max:255',  Rule::unique('conta_usuario')->ignore(auth()->user()->id),],
            'n_bi' => ['max:100'],
        ]);

        auth()->user()->update([
            'nome' => $request->get('nome'),
            'codigo_usuario' => $request->get('codigo_usuario'),
            'email' => $request->get('email') ,
            'status' => $request->get('status'),
            'imagem_perfin' => $request->get('imagem_perfin'),
            'n_bi' => $request->get('n_bi')
        ]);
        return back()->with('succes', 'Profile succesfully updated');
    }
}
