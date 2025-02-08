@extends('layouts.layout_loja')

@section('content')
    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="form-section p-4 mb-4">
                    <h3>Remover Produto: {{ $produto->nome }}</h3>
                    <p><strong>Categoria:</strong> {{ $produto->categoria->categoria }}</p>
                    <p><strong>Estoque:</strong> {{ $produto->estoque }}</p>
                    <p><strong>Preço:</strong> {{ $produto->precos->first()->preco ?? 'N/A' }}</p>
                    <p><strong>Descrição:</strong> {{ $produto->descricao }}</p>

                    <h5>Imagens do Produto</h5>
                    <div class="row">
                        @foreach($produto->imagens as $imagem)
                            <div class="col-md-3">
                                <img src="{{ asset('public/imagem_produto/' . $imagem->imagem) }}" class="img-fluid" alt="Imagem do produto">
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('produto.remover', $produto->id_produto) }}" method="POST" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('produto.lista') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-danger">Remover Produto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
