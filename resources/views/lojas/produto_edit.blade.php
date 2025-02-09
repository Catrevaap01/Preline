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
@if(session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="form-section p-4 mb-4">
                    <h3>Editar Produto: {{ $produtos->nome }}</h3>
                    <form action="{{ route('loja.produto.update', $produtos->id_produto) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nome" class="form-label">Nome do Produto</label>
                                <input type="text" id="nome" name="nome" class="form-control" value="{{ old('nome', $produtos->nome) }}" required>
                            </div>

                            <div class="col-md-6">
                            <div class="col-md-6">
                                <label class="form-label">Categoria </label>
                                <input type="text" name="categoria" class="form-control" value="{{ old('categoria', $produtos->categoria) }}"   required>
                            </div>

                            <div class="col-md-6">
    <label class="form-label">Disponível <span class="text-danger">*</span></label>
    <!-- Campo oculto para garantir que 'false' seja enviado se o checkbox não for marcado -->
    <input type="hidden" name="disponibilidade" value="0">
    <input type="checkbox" name="disponibilidade" value="1" class="form-check-input">
</div>

                            </div>

                            <div class="col-md-6">
                                <label for="preco" class="form-label">Preço</label>
                                <input type="number" id="preco" name="preco" class="form-control" step="0.01" value="{{ old('preco', $produtos->precos->first()->preco ?? '') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="estoque" class="form-label">Estoque</label>
                                <input type="number" id="estoque" name="quantidade_estoque" class="form-control" value="{{ old('quantidade_estoque', $produtos->precos->first()->quantidade_estoque ?? '') }}" required>
                            </div>

                            <div class="col-md-12">
                                <label for="descricao" class="form-label">Descrição</label>
                                <textarea id="descricao" name="descricao" class="form-control" rows="3">{{ old('descricao', $produtos->descricao) }}</textarea>
                            </div>

                            <div class="col-md-12">
                                <label for="images" class="form-label">Imagens</label>
                                <input type="file" id="images" name="images[]" class="form-control" multiple accept="image/*">
                            </div>

                            <div class="col-md-12 mt-3">
                                <h5>Imagens Atuais</h5>
                                <div class="row">
                                    @foreach($produtos->imagens as $imagem)
                                        <div class="col-md-3">
                                            <img src="{{ asset($imagem->imagem) }}" class="img-fluid" alt="Imagem do produto">
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-md-12 mt-4" style="position: absolute; top: 0;">
                                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
