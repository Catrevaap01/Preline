@php
use App\Models\Avaliacao;
@endphp

@extends('layouts.basic')
@section('content')
    <!-- Start Banner Hero -->
    <div id="template-mo-zay-hero-carousel" class="carousel slide" data-bs-ride="carousel">
        <ol class="carousel-indicators">
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="1"></li>
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <!-- Primeiro item do carousel -->
            <div class="carousel-item active">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="./assets/img/banner_img_01.jpg" alt="">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left align-self-center">
                                <h1 class="h1 text-success"><b>Preline</b> Compare</h1>
                                <h3 class="h2">Encontre as Melhores Ofertas em Um Só Lugar</h3>
                                <p>
                                    No nosso site, você encontra as melhores ofertas do mercado em um só lugar. Compare preços, economize tempo e dinheiro, e tome decisões de compra mais inteligentes, com a confiança de estar fazendo o melhor negócio.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Repita para outros itens do carousel -->
        </div>
        <!-- Controles do Carousel -->
        <a class="carousel-control-prev text-decoration-none w-auto ps-3" href="#template-mo-zay-hero-carousel" role="button" data-bs-slide="prev">
            <i class="fas fa-chevron-left"></i>
        </a>
        <a class="carousel-control-next text-decoration-none w-auto pe-3" href="#template-mo-zay-hero-carousel" role="button" data-bs-slide="next">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>
    <!-- End Banner Hero -->

    <!-- Categorias do mês - Produtos com menor preço por categoria -->
    <section class="container py-5">
        <div class="row text-center pt-3">
            <div class="col-lg-6 m-auto">
                <h1 class="h1">Categorias do mês</h1>
                <p>Produtos com os melhores preços por categoria!</p>
            </div>
        </div>

        <!-- Slider de categorias -->
        <div id="categoryCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($categorias as $index => $produto)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    <div class="row justify-content-center">
                        <div class="col-md-4 p-5 mt-3">
                            <a href="{{ route('produtos.show', $produto->id_produto) }}">
                                <img src="{{ $produto->imagens->first() ? asset($produto->imagens->first()->imagem) : asset('default-image.jpg') }}"
                                     class="rounded-circle img-fluid border category-image"
                                     alt="{{ $produto->nome }}">
                            </a>
                            <h5 class="text-center mt-3 mb-3">{{ $produto->nome }}</h5>
                            <div class="text-center">
                                <span class="h5 text-success">
                                    kz {{ number_format($produto->precos->first()->preco ?? 0, 2, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <!-- Controles do Carousel -->
            <button class="carousel-control-prev" type="button" data-bs-target="#categoryCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#categoryCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                <span class="visually-hidden">Próximo</span>
            </button>
        </div>
    </section>

    <!-- Produtos em destaque - Melhores avaliações com menor preço -->
    <section class="bg-light">
        <div class="container py-5">
            <!-- Título da seção -->
            <div class="row text-center py-3">
                <div class="col-lg-6 m-auto">
                    <h1 class="h1">Produtos em destaque</h1>
                    <p>Nossos produtos com os melhores preços!</p>
                </div>
            </div>
            <!-- Grid de produtos -->
            <div class="row">
                @foreach($produtos as $produto)
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <a href="{{ route('produtos.show', $produto->id_produto) }}">
                            <img src="{{ $produto->imagens->first() ? asset($produto->imagens->first()->imagem) : asset('default-image.jpg') }}"
                                 class="card-img-top product-image"
                                 alt="{{ $produto->produto_nome }}">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-truncate">{{ $produto->produto_nome }}</h5>
                            <small>{{ $produto }}</small>
                            <p class="card-text text-muted small">
                                {{ $produto->descricao_curta }}
                            </p>
                            <!-- Avaliação de Preço -->
                            @auth
                            @if (auth()->id() != $produto->id_avaliacao_user && auth()->check())
                            <div class="mt-3" id="avaliacao{{ $produto->id_preco }}">
                                <label for="avaliacao{{ $produto->id_preco }}">Avaliar Preço:</label>
                                <div class="rating" data-preco-id="{{ $produto->id_preco }}">
                                    <i class="far fa-star star" data-value="1"></i>
                                    <i class="far fa-star star" data-value="2"></i>
                                    <i class="far fa-star star" data-value="3"></i>
                                    <i class="far fa-star star" data-value="4"></i>
                                    <i class="far fa-star star" data-value="5"></i>
                                </div>
                                <input type="hidden" id="nota{{ $produto->id_preco }}" value="0">
                            </div>
                            @endif
                            @endauth
                            <div class="mt-auto">
                                <ul class="list-unstyled d-flex justify-content-between align-items-center mb-3">
                                    <li>
                                        @php
                                            $avaliacaoMedia = Avaliacao::mediaPorPreco($produto->id_preco) ?? 0;
                                            $numAvaliacao = Avaliacao::quantidadePorPreco($produto->id_preco)
                                        @endphp
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fa{{ $i <= $avaliacaoMedia ? 's' : 'r' }} fa-star text-warning"></i>
                                        @endfor
                                    </li>
                                    <li class="text-muted">
                                        kz {{ number_format($produto->precos->first()->preco ?? 0, 2, ',', '.') }}
                                    </li>
                                </ul>
                                <small>
                                    @if (auth()->check() && auth()->id() == $produto->id_avaliacao_user)
                                    Voce e mais {{ $numAvaliacao -1 }}

                                    @else
                                    {{ $numAvaliacao }}
                                    @endif
                                 pessoas avaliaram</small>
                                <a href="{{ route('produtos.show', $produto->id_produto) }}"
                                   class="btn btn-primary btn-sm w-100 btn-detalhes">
                                    Ver Detalhes
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <!-- Importante: Certifique-se de que jQuery está carregado antes do seu script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Font Awesome para os ícones de estrela -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <script>

       /* $(document).ready(function() {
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
                        alert('Avaliação registrada com sucesso!');
                        // Atualiza as estrelas com a resposta do servidor (se aplicável)
                        $('#avaliacao' + precoId).find('.rating').html(response.stars_html);
                    },
                    error: function() {
                        alert('Erro ao registrar a avaliação.');
                    }
                });

                // Atualiza visualmente as estrelas selecionadas
                $(this).siblings().removeClass('fas').addClass('far');
                $(this).prevAll().addBack().addClass('fas').removeClass('far');
            });

            // Efeito hover nas estrelas
            $('.star').hover(
                function() {
                    $(this).prevAll().addBack().addClass('fas').removeClass('far');
                },
                function() {
                    $(this).siblings().addBack().each(function() {
                        let ratingValue = $(this).data('value');
                        let precoId = $(this).closest('.rating').data('preco-id');
                        if (ratingValue <= $('#nota' + precoId).val()) {
                            $(this).addClass('fas').removeClass('far');
                        } else {
                            $(this).removeClass('fas').addClass('far');
                        }
                    });
                }
            );
        });*/


        document.addEventListener('DOMContentLoaded', () => {
    // Seleciona todas as divs de avaliação
    const avaliacoes = document.querySelectorAll('.rating');

    avaliacoes.forEach(avaliacao => {
        const estrelas = avaliacao.querySelectorAll('.star');
        const precoId = avaliacao.getAttribute('data-preco-id');

        estrelas.forEach(estrela => {
            estrela.addEventListener('click', () => {
                const valor = estrela.getAttribute('data-value');

                // Atualiza visualmente apenas as estrelas deste produto
                atualizarEstrelas(estrelas, valor);

                // Envia os dados ao servidor
                enviarAvaliacao(precoId, valor);
            });

            // Adiciona efeitos de hover (opcional)
            estrela.addEventListener('mouseover', () => {
                destacarEstrelas(estrelas, estrela.getAttribute('data-value'));
            });

            estrela.addEventListener('mouseout', () => {
                removerDestaqueEstrelas(estrelas);
            });
        });
    });
});

// Função para atualizar as estrelas após o clique
function atualizarEstrelas(estrelas, valor) {
    estrelas.forEach(e => {
        if (e.getAttribute('data-value') <= valor) {
            e.classList.add('selecionada');
        } else {
            e.classList.remove('selecionada');
        }
    });
}

// Funções para o efeito de hover (opcional)
function destacarEstrelas(estrelas, valor) {
    estrelas.forEach(e => {
        if (e.getAttribute('data-value') <= valor) {
            e.classList.add('destaque');
        } else {
            e.classList.remove('destaque');
        }
    });
}

function removerDestaqueEstrelas(estrelas) {
    estrelas.forEach(e => {
        e.classList.remove('destaque');
    });
}

// Função para enviar a avaliação ao servidor
function enviarAvaliacao(precoId, valor) {
    const url = '{{ route('produtos.avaliar') }}'; // Altere para a rota adequada
    const data = {
        id_preco: precoId,
        nota: valor
    };

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erro na requisição');
        }
        return response.json();
    })
    .then(resultado => {
        //console.log('Avaliação enviada com sucesso:', resultado);
        // Atualize a interface aqui, se necessário
    })
    .catch(error => {
        //console.error('Erro ao enviar a avaliação:', data);
    });
}



    </script>

    <script>

    </script>

    <!-- Estilos CSS -->
    <style>
        /* Estilos gerais */
        .card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            width: 100%;
            height: 250px; /* Altura fixa para uniformizar os cards */
            object-fit: cover;
        }

        .category-image {
            width: 200px;
            height: 200px; /* Tamanho fixo para imagens de categoria */
            object-fit: cover;
        }

        .btn-detalhes {
            transition: background-color 0.3s ease;
        }

        .btn-detalhes:hover {
            background-color: #0056b3;
        }

        /* Estilos para a avaliação */
        .rating {
            font-size: 1.2em;
            color: #ffc107;
        }

        .rating .far {
            color: #ddd;
        }

        .rating i {
            cursor: pointer;
            transition: color 0.2s;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .product-image {
                height: 200px;
            }
            .category-image {
                width: 150px;
                height: 150px;
            }
        }

        .star {
    cursor: pointer;
    color: gray;
    transition: color 0.2s;
}

.star.selecionada {
    color: gold;
}

.star.destaque {
    color: orange;
}

    </style>
@endsection
