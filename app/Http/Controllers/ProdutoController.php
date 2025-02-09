<?php
namespace App\Http\Controllers;
use App\Models\Produto;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Avaliacao;
use Illuminate\Support\Facades\DB;
use App\Models\Categoria;

class ProdutoController extends Controller
{

    public function index()
    {
        /*$produtos = Produto::with(['categoria', 'precos' => function($query) {
            $query->where('id_loja', session('id_loja')); // Filtra preços pela loja
        }, 'precos.loja', 'imagens'])
        ->whereHas('precos', function ($query) {
            $query->where('id_loja', session('id_loja')); // Garante que a loja tem preço associado ao produto
        })->paginate(10);*/

        /*$produtos = DB::table('preco')
            ->join('produto', 'preco.id_produto', '=', 'produto.id_produto')
            ->join('loja', 'preco.id_loja', '=', 'loja.id_loja')
            ->join('categoria', 'produto.id_categoria', '=', 'categoria.id_categoria')
            ->join('imagem_produto', 'produto.id_produto', '=', 'imagem_produto.id_produto')
            ->select('produto.nome as produto_nome', 'produto.id_produto', 'preco.id_preco', 'preco.preco', 'preco.quantidade_estoque', 'preco.codigo_preco', 'loja.nome as loja_nome', 'loja.codigo_loja', 'categoria.categoria as categoria_nome', 'imagem_produto.imagem')
            ->where('preco.preco', '>', 0)
            ->orderBy('preco', 'asc')
            ->paginate(10);*/  // 10 é o número de resultados por página

            $produtos = Produto::select(
                'produto.nome as produto_nome',
                'produto.id_produto',
                'preco.preco',
                'preco.id_preco',
                'categoria.categoria',
                'loja.nome as loja_nome',
                'avaliacao.id_usuario as id_avaliacao_user',
                'imagem_produto.imagem',
                'favorito.id_usuario as fav',
                'notificacao.id_usuario as alerta'
            )
            ->leftJoin('preco', 'preco.id_produto', '=', 'produto.id_produto')
            ->leftJoin('categoria', 'categoria.id_categoria', '=', 'produto.id_categoria')
            ->leftJoin('loja', 'loja.id_loja', '=', 'preco.id_loja')
            ->leftJoin('avaliacao', 'avaliacao.id_preco', '=', 'preco.id_preco')
            ->leftJoin('imagem_produto','imagem_produto.id_produto','=','produto.id_produto')
            ->leftJoin('favorito','favorito.id_produto','=','produto.id_produto')
            ->leftJoin('notificacao','notificacao.id_produto','=','produto.id_produto')
            ->groupBy(
                'produto_nome',
                'produto.id_produto',
                'preco.preco',
                'preco.id_preco',
                'categoria.categoria',
                'loja_nome',
                'avaliacao.id_usuario',
                'imagem_produto.imagem',
                'fav',
                'alerta'
            )
            ->orderBy('preco.preco', 'asc')
            ->limit(4)
                ->paginate(10);


        //dd($produtos);

        return view('produto.index', compact('produtos'));
    }
    // Visualizar produto
    public function show($id)
    {
        // Carregar o produto junto com suas informações de categoria, preços e imagens
        $produto = Produto::with(['categoria', 'precos', 'imagens'])->findOrFail($id);

        return view('produto.show', compact('produto'));
    }

    // Exibir formulário de edição
    public function edit($id)
    {
        $produto = Produto::with(['categoria', 'precos', 'imagens'])->findOrFail($id);
        return view('produto.show', compact('produto'));
    }

    // Atualizar produto
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'preco' => 'required|numeric',
            'estoque' => 'required|numeric',
            'category_id' => 'required|exists:categorias,id_categoria',
        ]);

        $produto = Produto::findOrFail($id);
        $produto->update([
            'nome' => $request->name,
            'preco' => $request->preco,
            'estoque' => $request->estoque,
            'id_categoria' => $request->category_id,
            'descricao' => $request->descricao,
        ]);

        return redirect()->route('produto.show', $produto->id_produto)->with('success', 'Produto atualizado com sucesso!');
    }

    // Deletar produto
    public function destroy($id)
    {
        $produto = Produto::findOrFail($id);
        $produto->delete();

        return redirect()->route('produto.index')->with('success', 'Produto deletado com sucesso!');
    }

    // Método para buscar produtos
    /*public function buscar(Request $request)
    {
        // Validação do termo de busca
        $request->validate([
            'q' => 'required|min:3|max:255', // O termo deve ter pelo menos 3 caracteres
            'preco_min' => 'nullable|numeric|min:0', // Filtro de preço mínimo
            'preco_max' => 'nullable|numeric|min:0', // Filtro de preço máximo
        ]);

        $termo = $request->input('q');  // Captura o termo da busca
        $precoMin = $request->input('preco_min');  // Filtro de preço mínimo
        $precoMax = $request->input('preco_max');  // Filtro de preço máximo

        // Realiza a busca nos produtos
        $produtos = Produto::with(['categoria', 'precos.loja', 'imagens'])
            ->where('nome', 'like', "%{$termo}%")  // Filtra os produtos pelo nome
            ->orWhereHas('categoria', function ($query) use ($termo) {
                $query->where('nome', 'like', "%{$termo}%");  // Filtra produtos pela categoria
            })
            ->orWhereHas('precos', function ($query) use ($termo) {
                $query->whereHas('loja', function ($query) use ($termo) {
                    $query->where('nome', 'like', "%{$termo}%");  // Filtra pelos preços e loja
                });
            });

        // Filtros de preço, se fornecidos
        if ($precoMin) {
            $produtos->whereHas('precos', function ($query) use ($precoMin) {
                $query->where('valor', '>=', $precoMin);
            });
        }

        if ($precoMax) {
            $produtos->whereHas('precos', function ($query) use ($precoMax) {
                $query->where('valor', '<=', $precoMax);
            });
        }

        // Ordenação por preço ou popularidade, conforme selecionado
        if ($request->input('ordenar_por') === 'preco') {
            $produtos->orderBy('precos.valor', 'asc');  // Ordena pelo preço de forma ascendente
        } elseif ($request->input('ordenar_por') === 'popularidade') {
            $produtos->orderBy('popularidade', 'desc');  // Ordena por popularidade (exemplo)
        }

        // Pagina os resultados com 10 itens por página
        $produtos = $produtos->paginate(10);

        // Retorna para a view com os produtos encontrados
        return view('produtos', compact('produtos'));
    }*/

    public function buscar(Request $request)
    {
        // Validação dos parâmetros de entrada
        $request->validate([
            'q' => 'nullable|string|max:255',
            'preco_min' => 'nullable|numeric|min:0',
            'preco_max' => 'nullable|numeric|min:0',
            'ordenar_por' => 'nullable|in:preco,popularidade',
            'categoria' => 'nullable|string|max:255',
        ]);

        $query = Produto::query()
            ->leftJoin('preco', 'preco.id_produto', '=', 'produto.id_produto')
            ->leftJoin('categoria', 'categoria.id_categoria', '=', 'produto.id_categoria')
            ->select('produto.*', 'preco.preco as preco', 'categoria.categoria');

        if ($request->q) {
            $query->where('produto.nome', 'like', '%' . $request->q . '%');
        }

        if ($request->preco_min) {
            $query->where('preco.preco', '>=', $request->preco_min);
        }

        if ($request->preco_max) {
            $query->where('preco.preco', '<=', $request->preco_max);
        }

        if ($request->categoria) {
            $query->where('categoria.categoria', 'like', '%' . $request->categoria . '%');
        }

        if ($request->ordenar_por) {
            if ($request->ordenar_por == 'preco') {
                $query->orderBy('preco.preco');
            } elseif ($request->ordenar_por == 'popularidade') {
                $query->orderBy('produto.popularidade');
            }
        }

        $produtos = $query->get();

        if ($produtos->isEmpty()) {
            return response()->json([
                'status' => 'success',
                'data' => [],
                'mensagem' => 'nenhum produto encontrados com sucesso',
            ]);
        } else {
            return response()->json([
                'status' => 'success',
                'data' => $produtos,
                'mensagem' => 'Produtos encontrados com sucesso',
            ]);
        }

        //dd($query->toSql);

        // Retornar os produtos em formato JSON


        //return view('produtos.index', compact('produtos'));
    }

    public function buscaSimples(Request $request)
{
    $termo = $request->get('pesquisa');

    $produtos = Produto::with(['precos', 'loja', 'imagens'])
        ->where('nome', 'LIKE', '%' . $termo . '%')
        ->limit(10)
        ->get();

    $resultados = $produtos->map(function ($produto) {
        return [
            'id_produto' => $produto->id_produto,
            'produto_nome' => $produto->nome,
            'preco' => $produto->precos->first()->preco ?? null,
            'imagem' => $produto->imagens->first()->imagem ?? null,
            //'loja_nome' => $produto->loja->loja_nome ?? null,
        ];
    });

    return response()->json($resultados);
}


    public function avaliar(Request $request)
    {
        try{
        if (auth()->user()) {
            // Validação de dados
            $request->validate([
                'id_preco' => 'required|exists:preco,id_preco',
                'nota' => 'required|integer|min:1|max:5',
            ]);

            //dd( $request->validate(['id_preco' => 'required|exists:preco,id_preco',nota' => 'required|integer|min:1|max:5',]));

            // Salvar avaliação
            Avaliacao::create([
                'id_preco' => $request->id_preco,
                'nota' => $request->nota,
                'id_usuario' => auth()->id()
            ]);

            return response()->json(['success' => true]);
        }else{
            return response()->json(['success' => false]);
        }
    }catch(\PDOException){
        return response()->json(['success' => false]);
    }
    }


    public function produtoShow($id)
    {
        // Carregar o produto com os dados relacionados, mas apenas os da loja específica

        $produtos = Produto::with([
            'categoria',
            'precos.loja', // Carrega todos os preços e suas lojas relacionadas
            'imagens'
        ])
            ->whereHas('precos') // Garante que o produto tenha pelo menos um preço
            ->findOrFail($id); // Define o número de itens por página

        //dd($produtos);

        return view('home.produto_show', compact('produtos'));
    }

    public function homeProduto()
    {
        // Categorias com produtos de menor preço
        /*$produtos = Produto::with([
            'categoria',
            'precos.loja', // Carrega todos os preços e suas lojas relacionadas
            'imagens'
        ])
            ->whereHas('precos')->orderBy('precos.preco', 'asc') // Garante que o produto tenha pelo menos um preço
            ->get();*/

        // Produtos em destaque
        /*$produtos = Produto::with(['precos' => function($query) {
            $query->orderBy('precos')->whereHas('avaliacoes')
            ->withAvg('avaliacoes', 'nota')
            ->orderBy('avaliacao_avg_nota', 'desc');
        }, 'categoria', 'loja'])
        ->take(6)
        ->get();*/

        /*$produtos = Produto::select(
            'produto.nome',
            'produto.id_produto',
            'preco.preco',
            'preco.id_preco',
            'categoria.categoria',
            'loja.nome',
            'avaliacao.id_usuario as id_avaliacao_user'
        )
            ->leftJoin('preco', 'preco.id_produto', '=', 'produto.id_produto')
            ->leftJoin('categoria', 'categoria.id_categoria', '=', 'produto.id_categoria')
            ->leftJoin('loja', 'loja.id_loja', '=', 'preco.id_loja')
            ->rightJoin('avaliacao','avaliacao.id_preco', '=', 'preco.id_preco')
            ->orderBy('preco', 'asc')
            ->get();*/

$produtos = Produto::select(
    'produto.nome as produto_nome',
    'produto.id_produto',
    'preco.preco',
    'preco.id_preco',
    'categoria.categoria',
    'loja.nome as loja_nome',
    'avaliacao.id_usuario as id_avaliacao_user',
    'favorito.id_usuario as fav',
    'notificacao.id_usuario as alerta'
)
->leftJoin('preco', 'preco.id_produto', '=', 'produto.id_produto')
->leftJoin('categoria', 'categoria.id_categoria', '=', 'produto.id_categoria')
->leftJoin('loja', 'loja.id_loja', '=', 'preco.id_loja')
->leftJoin('avaliacao', 'avaliacao.id_preco', '=', 'preco.id_preco')
->leftJoin('favorito','favorito.id_produto','=','produto.id_produto')
->leftJoin('notificacao','notificacao.id_produto','=','produto.id_produto')
->groupBy(
    'produto_nome',
    'produto.id_produto',
    'preco.preco',
    'preco.id_preco',
    'categoria.categoria',
    'loja_nome',
    'avaliacao.id_usuario',
    'fav',
    'alerta'
)
->orderBy('preco.preco', 'asc')
->limit(3)
->get();


        $categorias = Produto::select(
            'produto.nome',
            'produto.id_produto',
            'preco.preco',
            'categoria.categoria',
            'loja.nome'
        )
            ->leftJoin('preco', 'preco.id_produto', '=', 'produto.id_produto')
            ->leftJoin('categoria', 'categoria.id_categoria', '=', 'produto.id_categoria')
            ->leftJoin('loja', 'loja.id_loja', '=', 'preco.id_loja')
            ->where('categoria.categoria', 'comida')->orderBy('preco', 'asc')
            ->get();

        //dd($produtos);

        return view('home.index', compact('produtos', 'categorias'));
    }


}
