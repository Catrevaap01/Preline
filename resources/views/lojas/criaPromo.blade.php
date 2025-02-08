@extends('layouts.layout_loja')

@section('styles')
    <style>
     main{
    height: 400px;
    overflow: auto;
    }
    </style>
@endsection

@section('content')
<div class="container" style="height: 300px;">
    <h2>Criar Promoção</h2>
    <form action="{{ route('loja.cria.promo') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="id_preco">Preço do Produto</label>
            <select class="form-control" id="id_preco" name="id_preco" required>
                <option value="">Selecione o Preço</option>
                @foreach($precos as $preco)
                    <option value="{{ $preco->id_preco }}">{{ $preco->produto->nome }} - R$ {{ number_format($preco->preco, 2, ',', '.') }}</option>
                @endforeach
            </select>
            @error('id_preco')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="data_inicio">Data de Início</label>
            <input type="datetime-local" class="form-control" id="data_inicio" name="data_inicio" required>
            @error('data_inicio')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="data_fim">Data de Fim</label>
            <input type="datetime-local" class="form-control" id="data_fim" name="data_fim" required>
            @error('data_fim')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="codigo_promocao">Código da Promoção</label>
            <input type="text" class="form-control" id="codigo_promocao" name="codigo_promocao" required>
            @error('codigo_promocao')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="novo_preco">Novo Preço</label>
            <input type="number" step="0.01" class="form-control" id="novo_preco" name="novo_preco" required>
            @error('novo_preco')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="quantidade">Quantidade</label>
            <input type="number" class="form-control" id="quantidade" name="quantidade" required>
            @error('quantidade')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="descricao">Descrição (opcional)</label>
            <textarea class="form-control" id="descricao" name="descricao"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Criar Promoção</button>
    </form>
</div>
@endsection
