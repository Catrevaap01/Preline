@extends('layouts.layout_loja')

@section('content')
<div class="container">
    <h2>Editar Promoção: {{ $promocao->codigo_promocao }}</h2>

    <form action="{{ route('promocoes.update', $promocao->id_promocao) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="id_preco">Preço do Produto</label>
            <select class="form-control" id="id_preco" name="id_preco" required>
                <option value="">Selecione o Preço</option>
                @foreach($precos as $preco)
                    <option value="{{ $preco->id_preco }}" @if($preco->id_preco == $promocao->id_preco) selected @endif>
                        {{ $preco->produto->nome }} - R$ {{ number_format($preco->preco, 2, ',', '.') }}
                    </option>
                @endforeach
            </select>
            @error('id_preco')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="data_inicio">Data de Início</label>
            <input type="datetime-local" class="form-control" id="data_inicio" name="data_inicio" value="{{ \Carbon\Carbon::parse($promocao->data_inicio)->format('Y-m-d\TH:i') }}" required>
        </div>

        <div class="form-group">
            <label for="data_fim">Data de Fim</label>
            <input type="datetime-local" class="form-control" id="data_fim" name="data_fim" value="{{ \Carbon\Carbon::parse($promocao->data_fim)->format('Y-m-d\TH:i') }}" required>
        </div>

        <div class="form-group">
            <label for="codigo_promocao">Código da Promoção</label>
            <input type="text" class="form-control" id="codigo_promocao" name="codigo_promocao" value="{{ $promocao->codigo_promocao }}" required>
        </div>

        <div class="form-group">
            <label for="novo_preco">Novo Preço</label>
            <input type="number" step="0.01" class="form-control" id="novo_preco" name="novo_preco" value="{{ $promocao->novo_preco }}" required>
        </div>

        <div class="form-group">
            <label for="quantidade">Quantidade</label>
            <input type="number" class="form-control" id="quantidade" name="quantidade" value="{{ $promocao->quantidade }}" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao">{{ $promocao->descricao }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Atualizar Promoção</button>
    </form>
</div>
@endsection
