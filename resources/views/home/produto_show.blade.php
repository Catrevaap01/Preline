@extends('layouts.basic')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Coluna de Imagens -->
        <div class="col-md-6">
            @if($produtos->imagens->isNotEmpty())
                <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($produtos->imagens as $key => $imagem)
                            <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                <img src="{{ asset($imagem->imagem) }}"
                                     class="d-block w-100 rounded"
                                     alt="Imagem do produto"
                                     style="max-height: 500px; object-fit: contain;">
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Próximo</span>
                    </button>
                </div>
            @else
                <div class="bg-light rounded text-center p-5">
                    <i class="bi bi-image fs-1 text-muted"></i>
                    <p class="text-muted mt-2">Nenhuma imagem disponível</p>
                </div>
            @endif
        </div>

        <!-- Coluna de Detalhes -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h1 class="card-title display-6">{{ $produtos->nome }}</h1>
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary me-2">{{ $produtos->categoria_nome }}</span>
                    </div>

                    <div class="mb-4">
                        <h5 class="mb-3">Preços na Loja:</h5>
                        <div class="list-group">
                            @foreach($produtos->precos as $preco)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $preco->loja->nome }}</h6>
                                        <small class="text-muted">Atualizado em: {{ $preco->updated_at->format('d/m/Y') }}</small>
                                        <small class="text-muted">Código: {{ $preco->codigo_preco }}</small>
                                    </div>
                                    <span class="badge bg-success fs-5">kz {{ number_format($preco->preco, 2, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5>Descrição do Produto:</h5>
                        <p class="text-muted">{{ $produtos->precos->first()->descricao ?? 'Nenhuma descrição disponível' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        padding: 1rem;
    }
</style>
@endpush
