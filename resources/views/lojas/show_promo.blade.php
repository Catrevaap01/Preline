@extends('layouts.layout_loja')

@section('content')
<div class="container">
    <h2>Promoção: {{ $promocao->codigo_promocao }}</h2>

    <table class="table">
        <tr>
            <th>Produto</th>
            <td>{{ $promocao->preco->produto->nome }}</td>
        </tr>
        <tr>
            <th>Data Início</th>
            <td>{{ \Carbon\Carbon::parse($promocao->data_inicio)->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <th>Data Fim</th>
            <td>{{ \Carbon\Carbon::parse($promocao->data_fim)->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <th>Código Promoção</th>
            <td>{{ $promocao->codigo_promocao }}</td>
        </tr>
        <tr>
            <th>Antigo Preço</th>
            <td>R$ {{ number_format($promocao->antigo_preco, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Novo Preço</th>
            <td>R$ {{ number_format($promocao->novo_preco, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Quantidade</th>
            <td>{{ $promocao->quantidade }}</td>
        </tr>
        <tr>
            <th>Descrição</th>
            <td>{{ $promocao->descricao }}</td>
        </tr>
    </table>

    <a href="{{ route('promocoes.edit', $promocao->id_promocao) }}" class="btn btn-warning">Editar</a>
    <form action="{{ route('promocoes.destroy', $promocao->id_promocao) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Remover</button>
    </form>
</div>
@endsection
