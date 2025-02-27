@extends('layouts.layout_admin')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>Detalhes da Loja</h2>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    @if($loja->imagem_perfil)
                        <img src="{{ asset($loja->imagem_perfil) }}"
                             class="img-fluid rounded"
                             alt="Imagem da Loja">
                    @else
                        <div class="bg-secondary text-light p-5">
                            <i class="fas fa-store fa-3x"></i>
                            <p class="mt-2">Sem imagem</p>
                        </div>
                    @endif
                </div>
                <div class="col-md-8">
                    <dl class="row">
                        <dt class="col-sm-3">Código:</dt>
                        <dd class="col-sm-9">{{ $loja->codigo_loja }}</dd>

                        <dt class="col-sm-3">Nome:</dt>
                        <dd class="col-sm-9">{{ $loja->nome }}</dd>

                        <dt class="col-sm-3">NIF:</dt>
                        <dd class="col-sm-9">{{ $loja->NIF }}</dd>

                        <dt class="col-sm-3">Status:</dt>
                        <dd class="col-sm-9">
                            <span class="badge {{ $loja->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $loja->status ? 'Ativa' : 'Inativa' }}
                            </span>
                        </dd>

                        <dt class="col-sm-3">Descrição:</dt>
                        <dd class="col-sm-9">{{ $loja->descricao }}</dd>

                        <dt class="col-sm-3">Cadastrada em:</dt>
                        <dd class="col-sm-9">{{ $loja->created_at->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-3">Última atualização:</dt>
                        <dd class="col-sm-9">{{ $loja->updated_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('adm.loja') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </div>
</div>
@endsection
