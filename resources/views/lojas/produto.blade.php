@extends('layouts.layout_loja')

@section('content')
<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <h4 class="card-title">Produtos Disponíveis</h4>
                <a href="{{ route('loja.criar') }}" class="btn btn-primary ms-auto">
                    <i class="fa fa-plus"></i> Adicionar Produto
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Preço</th>
                            <th>Categoria</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produtos as $produto)
                            <tr>
                                <td>{{ $produto->nome }}</td>
                                <td>{{ number_format($produto->precos->first()->preco, 2, ',', '.') }} kz</td>
                                <td>{{ $produto->categoria->categoria }}</td>
                                <td>
                                    <a href="{{ route('loja.produto.show', $produto->id_produto) }}" class="btn btn-info btn-sm">
                                        <i class="fa fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('loja.produto.edit', $produto->id_produto) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('loja.produto.destroy', $produto->id_produto) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja remover este produto?');">
                                            <i class="fa fa-trash"></i> Remover
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Links de paginação -->
                <div class="d-flex justify-content-between">
                    <div>
                        Exibindo {{ $produtos->firstItem() }} a {{ $produtos->lastItem() }} de {{ $produtos->total() }} produtos
                    </div>
                    <div>
                        {{ $produtos->links() }} <!-- Links de navegação da paginação -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
