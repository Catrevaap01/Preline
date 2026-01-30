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

    public function store(Request $request)//: RedirectResponse
{
    try {
        DB::beginTransaction();

        //dd($request->all());
        // Validação
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'n_bi' => ['required', 'string', 'max:20'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:conta_usuario,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()->min(8)->letters()->numbers()->mixedCase()->symbols()->uncompromised()],
            'nome_loja' => ['required', 'string', 'max:255'],
            'NIF'=> ['required', 'string', 'max:25'],
            'descricao_loja' => ['required', 'string', 'max:400'],
            'imagem_perfil_loja' => ['nullable', 'image', 'max:5120'], // Validação do arquivo de imagem
        ]);

        // Armazenamento da imagem, se houver
        $imagePath = null;
        if ($request->hasFile('imagem_perfil_loja') && $request->file('imagem_perfil_loja')->isValid()) {
            $imagePath = $request->file('imagem_perfil_loja');

            $imageName = time() . '-' . uniqid() . '.' . $imagePath->getClientOriginalExtension();
            $imagePath->move(public_path('imagem_loja'), $imageName);
            $path = "imagem_loja/$imageName";
        }

        // Criação do usuário
        $user = User::create([
            'codigo_usuario' => User::gerarCodigo(User::class, 'codigo_usuario','US'),
            'nome' => $request->nome,
            'n_bi' => $request->n_bi,
            'email' => $request->email,
            'status' => true,
            'password' => Hash::make($request->password),
            'tipo_usuario' => 'gestor',
            //'imagem_perfil' => $path,  // Salva o caminho da imagem
        ]);

        // Criação da loja
        $loja = Loja::create([
            'codigo_loja' => Loja::gerarCodigo(Loja::class, 'codigo_loja','LJ'),
            'nome' => $request->nome_loja,
            'NIF' => $request->NIF,
            'descricao' => $request->descricao_loja,
            'status' => true,
            'imagem_perfil' => $path,  // Salva o caminho da imagem
        ]);

        // Criação da relação entre usuário e loja
        UsuarioLoja::create([
            'nivel_acesso' => 0,
            'id_loja' => $loja->id_loja,
            'id_usuario' => $user->id_usuario
        ]);

        DB::commit();

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('loja.produto');
        //return response()->json(['message' => 'Loja e usuário cadastrados com sucesso.']);

    } catch (\Exception $e) {
        DB::rollBack();

        return back()->with('error', 'erro ao registrar a sua loja! '. $e->getMessage());

        //return redirect('/');
        //return response()->json(['error' => 'Falha ao cadastrar loja e/ou usuário.', 'details' => $e->getMessage()], 500);
    }
}

}
