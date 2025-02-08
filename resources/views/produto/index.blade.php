@php
use App\Models\Avaliacao;
@endphp
@extends('layouts.basic')

@section('content')

<!-- Grid de Produtos Ajustada -->
<div class="container py-3" id="produtos">
    <div class="row g-2" id="produtos-grid">
        @foreach($produtos as $produto)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-3">
                <!-- Imagem do Produto -->
                <div class="position-relative">
                    <img src="{{ asset($produto->imagem ?? 'default.jpg') }}"
                         class="card-img-top img-fluid product-image rounded-top-3"
                         alt="{{ $produto->produto_nome }}">
                    <!-- Badge de Novo Produto ou Desconto -->
                    @if(isset($produto->novo) && $produto->novo)
                    <span class="badge bg-success position-absolute top-0 start-0 m-2">Novo</span>
                    @endif
                    @if(isset($produto->desconto) && $produto->desconto > 0)
                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">-{{ $produto->desconto }}%</span>
                    @endif
                </div>
                <!-- Corpo do Card -->
                <div class="card-body d-flex flex-column p-2">
                    <h6 class="card-title text-truncate mb-1">{{ $produto->produto_nome }}</h6>
                    <p class="card-text text-muted small mb-1">{{ $produto->categoria_nome ?? '' }}</p>
                    <!-- Preço -->
                    <div class="mt-auto">
                        <div class="d-flex align-items-center">
                            @if(isset($produto->preco_original) && $produto->preco_original > $produto->preco)
                            <span class="text-muted text-decoration-line-through me-1">
                                kz {{ number_format($produto->preco_original, 2, ',', '.') }}
                            </span>
                            @endif
                            <span class="h6 text-primary mb-0">
                                kz {{ number_format($produto->preco, 2, ',', '.') }}
                            </span>
                        </div>
                        <!-- Botão de Ver Detalhes -->
                        <div class="mt-2">
                            <a href="{{ route('produtos.show', $produto->id_produto) }}"
                               class="btn btn-outline-primary btn-sm w-100">
                                <i class="fas fa-eye me-1"></i> Ver Detalhes
                            </a>
                        </div>
                        <!-- Avaliação de Preço -->
                        <div class="mt-2" id="avaliacao{{ $produto->id_preco }}">
                            @if (auth()->id() != $produto->id_avaliacao_user && auth()->check())
                            <label for="avaliacao{{ $produto->id_preco }}" class="form-label mb-1">Avaliar Preço:</label>
                            <div class="rating d-flex align-items-center" data-preco-id="{{ $produto->id_preco }}">
                                <i class="far fa-star star" data-value="1"></i>
                                <i class="far fa-star star" data-value="2"></i>
                                <i class="far fa-star star" data-value="3"></i>
                                <i class="far fa-star star" data-value="4"></i>
                                <i class="far fa-star star" data-value="5"></i>
                            </div>
                            <input type="hidden" id="nota{{ $produto->id_preco }}" value="0">
                          @endif
                            @php
                            $numAvaliacao = Avaliacao::quantidadePorPreco($produto->id_preco) ?? 0;
                            @endphp
                            <small>
                                    @if (auth()->id() == $produto->id_avaliacao_user && auth()->check())
                                    Voce e mais {{ $numAvaliacao -1 }}
                                    @else
                                    {{ $numAvaliacao }}
                                    @endif
                                 pessoas avaliaram</small>
                            @php
                                $avaliacaoMedia = Avaliacao::mediaPorPreco($produto->id_preco) ?? 0;
                            @endphp
                            <div class="mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa{{ $i <= $avaliacaoMedia ? 's' : 'r' }} fa-star text-warning me-1"></i>
                                @endfor
                                <small class="text-muted">({{ $numAvaliacao }})</small>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Rodapé do Card -->
                <div class="card-footer text-center bg-transparent border-0 p-1">
                    <small class="text-muted">{{ $produto->loja_nome }}</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>



    <!-- Paginação Estilizada -->
    <div class="mt-5" id="pagination">
        {{ $produtos->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

    // Lógica de Avaliação com AJAX
    $(document).ready(function() {
        $('.star').on('click', function() {
            let precoId = $(this).closest('.rating').data('preco-id');
            let ratingValue = $(this).data('value');
            $('#nota' + precoId).val(ratingValue);

            $.ajax({
                url: '{{ route('produtos.avaliar') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id_preco: precoId,
                    nota: ratingValue,
                },
                success: function(response) {
                    //alert('Avaliação registrada com sucesso!');
                    $('#avaliacao' + precoId).find('.rating').html(response.stars_html);
                },
                error: function() {
                    //alert('Erro ao registrar a avaliação.');
                }
            });

            // Atualiza a visualização das estrelas
            $(this).siblings().removeClass('fas').addClass('far');
            $(this).prevAll().addClass('fas').removeClass('far');
            $(this).addClass('fas').removeClass('far');
        });
    });

</script>

<!-- Estilos CSS -->
<style>
    .hover-effect {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-effect:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }
    .product-image {
        height: 250px;
        object-fit: cover;
        border-top-left-radius: .25rem;
        border-top-right-radius: .25rem;
    }
    .card-title {
        font-weight: bold;
        color: #333;
    }
    .rating {
        font-size: 1.2em;
    }
    .rating i {
        cursor: pointer;
        color: #ddd;
        transition: color 0.2s;
    }
    .rating i.fas {
        color: #ffc107;
    }
    .rating i:hover,
    .rating i:hover ~ i {
        color: #ffc107;
    }
    .btn-detalhes {
        transition: all 0.3s ease;
        padding: 0.5rem 1rem;
    }
    .btn-detalhes:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .card-footer {
        background-color: #f8f9fa;
    }
</style>

@endsection
