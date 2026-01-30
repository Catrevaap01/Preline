<?php

namespace App\Http\Controllers\Loja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Loja;
use App\Models\Produto;
use App\Models\Preco;
use App\Models\Categoria;
use App\Models\ImagemProduto;
use phpDocumentor\Reflection\Types\Boolean;
use App\Models\Promocao;

class LojaController extends Controller
{
    private $idLoja;
     public function __construct() {
        $this->idLoja = session('id_loja');
     }

    public function index(){
        return view('lojas.index');
    }

    public function produtos(){
        //$produtos = Produto::all();
        //$produtos = Produto::paginate(20);
        //$precos = Preco::all();

        $produtos = Produto::with(['categoria', 'precos' => function($query) {
            $query->where('id_loja', session('id_loja')); // Filtra preços pela loja
        }, 'precos.loja', 'imagens'])
        ->whereHas('precos', function ($query) {
            $query->where('id_loja', session('id_loja')); // Garante que a loja tem preço associado ao produto
        })->paginate(10); // Define o número de itens por página
        /*$lojaId = 1; // Replace with the desired store ID
        $perPage = 10; // Number of items per page

        $precos = Preco::with(['produto.categoria', 'loja'])
            ->where('id_loja', $lojaId)
            ->paginate($perPage);*/

        //dd(session('id_loja'));

        /*$produtos = [
            'nome' => 'justino',
            'preco' => '1000'
        ];*/
        return view('lojas.produto', compact('produtos'));
    }

    public function gestores(){
        return view('lojas.gestore');
    }

    public function createProduto(Request $request){
            // Validação dos dados
            $validated = $request->validate([
                'nome' => 'required|string|max:255',
                'categoria' => 'required|string|max:255',
                'preco' => 'required|numeric',
                'quantidade_estoque' => 'required|integer',
                'disponibilidade' => 'required|boolean',
                'descricao' => 'nullable|string|max:300',
                'imagem.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:5048'
            ]);

            // Iniciando a transação
            DB::beginTransaction();

            try {
                // Criar ou buscar a categoria
                $categoria = Categoria::firstOrCreate([
                    'categoria' => $validated['categoria']
                ]);

                // Criar o Produto
                $produto = Produto::firstOrCreate([
                    'nome' => $validated['nome'],
                    'id_categoria' => $categoria->id_categoria,
                ]);

                // Criar o Preço para o Produto
                $preco = Preco::create([
                    'codigo_preco' => Preco::gerarCodigo(Preco::class, 'codigo_preco', 'PRE'),
                    'preco' => $validated['preco'],
                    'quantidade_estoque' => $validated['quantidade_estoque'],
                    'disponibilidade' => (Bool)$validated['disponibilidade'],
                    'descricao' => $validated['descricao'],
                    'id_produto' => $produto->id_produto,
                    'id_loja' => session('id_loja'),
                ]);

                 // Verificar se imagens foram enviadas
    if ($request->hasFile('imagem')) {
        $uploadedImages = $request->file('imagem');
        foreach ($uploadedImages as $image) {
            // Gerar um nome único para a imagem
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

            // Salvar a imagem na pasta 'public/imagem_produto'

            $image->move(public_path('imagem_produto'), $imageName);
            $imagePath = 'imagem_produto/' . $imageName;  // 'public' é o disco configurado no Laravel

            // Armazenar o caminho da imagem no banco de dados
            ImagemProduto::create([
                'imagem' => $imagePath, // Salva o caminho da imagem no banco
                'id_produto' => $produto->id_produto,
                'id_loja' => session('id_loja')
            ]);
        }
    }

                // Commit da transação se tudo der certo
                DB::commit();
                return back()->with('message', 'sucesso ao registrar produto!');
                //return response()->json(['status' => 'sucesso', 'produto' => $produto]);

            } catch (\Exception $e) {
                // Caso algo dê errado, faz rollback de todas as operações
                DB::rollBack();
                $m = $e->getMessage();
                return back()->with('error', "'erro ao registrar produto!' $m");
                //return response()->json(['status' => 'erro', 'message' => $e->getMessage()], 500);
        }

    }

    public function create(){
        return view('lojas.criarProduto');
    }

    public function produtoShow($id)
{
    // Carregar o produto com os dados relacionados, mas apenas os da loja específica

        $produtos = Produto::with(['categoria', 'precos' => function($query) {
            $query->where('id_loja', session('id_loja')); // Filtra preços pela loja
        }, 'precos.loja', 'imagens'])
        ->whereHas('precos', function ($query) {
            $query->where('id_loja', session('id_loja')); // Garante que a loja tem preço associado ao produto
        })->findOrFail($id); // Define o número de itens por página

        //$historia = Historia::where('id_preco',$id_preco);

    //dd($produtos);

    return view('lojas.produto_show', compact('produtos'));
}

public function produtoEdit($id)
{
    // Carregar o produto com os dados relacionados, mas apenas os da loja específica
    $produtos = Produto::with(['categoria', 'precos.loja', 'imagens'])
        ->whereHas('precos', function ($query) {
            $query->where('id_loja', session('id_loja'));
        })->findOrFail($id);

    return view('lojas.produto_edit', compact('produtos'));
}

public function produtoUpdate(Request $request, $id)
{
    // Validação dos dados
    $validated = $request->validate([
        'nome' => 'required|string|max:255',
        'categoria' => 'required|string|max:255',
        'preco' => 'required|numeric',
        'quantidade_estoque' => 'required|integer',
        'disponibilidade' => 'required|boolean',
        'descricao' => 'nullable|string',
        'imagem.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
    ]);

    // Iniciando a transação
    DB::beginTransaction();

    try {
        // Buscar ou criar a categoria
        $categoria = Categoria::firstOrCreate([
            'categoria' => $validated['categoria']
        ]);

        // Atualizar o Produto
        $produto = Produto::findOrFail($id);
        $produto->update([
            'nome' => $validated['nome'],
            'id_categoria' => $categoria->id_categoria,
        ]);

        // Atualizar o Preço do Produto
        $preco = Preco::where('id_produto', $produto->id_produto)
            ->where('id_loja', session('id_loja'))
            ->first();

        if ($preco) {
            $preco->update([
                'preco' => $validated['preco'],
                'quantidade_estoque' => $validated['quantidade_estoque'],
                'disponibilidade' => (bool)$validated['disponibilidade'],
                'descicao' => $validated['descricao']
            ]);
        }

        // Verificar se imagens foram enviadas
        if ($request->hasFile('imagem')) {
            $uploadedImages = $request->file('imagem');
            foreach ($uploadedImages as $image) {
                // Gerar um nome único para a imagem
                $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

                // Salvar a imagem na pasta 'public/imagem_produto'
                $image->move(public_path('imagem_produto'), $imageName);
                $imagePath = 'imagem_produto/' . $imageName;

                // Armazenar o caminho da imagem no banco de dados
                ImagemProduto::create([
                    'imagem' => $imagePath, // Salva o caminho da imagem no banco
                    'id_produto' => $produto->id_produto,
                    'id_loja' => session('id_loja')
                ]);
            }
        }

        // Commit da transação se tudo der certo
        DB::commit();
        return back()->with('message', 'Produto atualizado com sucesso!');
        //return response()->json(['status' => 'sucesso', 'message' => 'Produto atualizado com sucesso!']);
    } catch (\Exception $e) {
        // Caso algo dê errado, faz rollback de todas as operações
        DB::rollBack();
        return back()->with('error', 'nao foi possivel atualizado com sucesso!');
        ///return response()->json(['status' => 'erro', 'message' => $e->getMessage()], 500);
    }
}

public function produtoDestroy($id) {
    DB::beginTransaction();

    try {
        // Buscar o produto
        $produto = Produto::with(['precos', 'imagens'])
            ->whereHas('precos', function ($query) {
                $query->where('id_loja', $this->idLoja);
            })
            ->findOrFail($id);

        // Remover as imagens associadas ao produto
        foreach ($produto->imagens as $imagem) {
            // Remover a imagem física do servidor
            if (file_exists(public_path($imagem->imagem))) {
                unlink(public_path($imagem->imagem)); // Deleta a imagem
            }
            // Remover o registro da imagem no banco
            $imagem->delete();
        }

        // Remover os preços associados ao produto
        foreach ($produto->precos as $preco) {
            // Verifica se o preço está associado à loja atual antes de deletar
            if ($preco->id_loja == $this->idLoja) {
                $preco->delete();
            }
        }

        // Finalmente, remover o produto
        $produto->delete();

        DB::commit();

        return response()->json(['status' => 'sucesso', 'message' => 'Produto deletado com sucesso!']);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['status' => 'erro', 'message' => $e->getMessage()], 500);
    }
}

public function criarPromocao(Request $request)
{
    // Validação dos dados da promoção
    $validated = $request->validate([
        'id_preco' => 'required|exists:preco,id_preco',
        'data_inicio' => 'required|date|after:today',
        'data_fim' => 'required|date|after:data_inicio',
        'novo_preco' => 'required|numeric',
        'quantidade' => 'required|integer',
        'descricao' => 'nullable|string|max:500',
    ]);

    DB::beginTransaction();

    try {
        // Obter o preço associado ao id_preco
        $preco = Preco::findOrFail($validated['id_preco']);

        // Verificar se o preço é válido para a loja
        if ($preco->id_loja != session('id_loja')) {
            return response()->json(['status' => 'erro', 'message' => 'Este preço não pertence à sua loja.'], 500);
        }

        // Criar a promoção
        $promocao = Promocao::create([
            'id_preco' => $validated['id_preco'],
            'data_inicio' => $validated['data_inicio'],
            'data_fim' => $validated['data_fim'],
            'codigo_promocao' => Promocao::gerarCodigo(Promocao::class, 'codigo_promocao', 'PROM'),
            'novo_preco' => $validated['novo_preco'],
            'antigo_preco' => $preco->preco,
            'quantidade' => $validated['quantidade'],
            'descricao' => $validated['descricao'],
        ]);

        // Commit da transação
        DB::commit();

        //return redirect()->route('loja.index.promo')->with('status', 'Promoção criada com sucesso!');
    } catch (\Exception $e) {
        // Rollback da transação em caso de erro
        DB::rollBack();
        return response()->json(['status' => 'erro', 'message' => $e->getMessage()], 500);
    }
}

public function showPromocao($id)
{
    // Buscar a promoção com seus detalhes
    $promocao = Promocao::with(['preco.produto'])->findOrFail($id);

    return view('lojas.show_promo', compact('promocao'));
}


public function editPromocao($id)
{
    // Buscar a promoção com seus detalhes
    $promocao = Promocao::with(['preco.produto'])->findOrFail($id);
    $precos = Preco::where('id_loja', session('id_loja'))->get(); // Carregar os preços disponíveis para a loja

    return view('loja.edit.promo', compact('promocao', 'precos'));
}


public function removePromocao($id)
{
    // Encontrar a promoção e deletar
    $promocao = Promocao::findOrFail($id);
    $promocao->delete();

    //return redirect()->route('loja.show.promo')->with('status', 'Promoção removida com sucesso!');
}


}


