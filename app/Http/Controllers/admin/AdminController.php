<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Loja;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function user(Request $request)
    {
        $search = $request->input('search');

        $usuarios = User::when($search, function ($query) use ($search) {
            return $query->where('nome', 'like', "%$search%")
                ->orWhere('codigo_usuario', 'like', "%$search%")
                ->orWhere('n_bi', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%");
        })
            ->orderBy('id_usuario', 'desc')
            ->paginate(10);

        return view('admin.user', compact('usuarios', 'search'));
        //return view('admin.user');
    }

    public function loja(Request $request)
    {
        $search = $request->input('search');

        $lojas = Loja::when($search, function ($query) use ($search) {
            return $query->where('nome', 'like', "%$search%")
                ->orWhere('codigo_loja', 'like', "%$search%")
                ->orWhere('NIF', 'like', "%$search%")
                ->orWhere('descricao', 'like', "%$search%");
        })
            ->orderBy('id_loja', 'desc')
            ->paginate(10);

        return view('admin.loja', compact('lojas', 'search'));
        //return view('admin.loja')
    }

    public function show($id)
    {
        $usuario = User::findOrFail($id);
        return view('usuarios.show', compact('usuario'));
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->delete();

        return redirect()->route('adm.user')->with('success', 'Usuário excluído com sucesso');
    }
}
