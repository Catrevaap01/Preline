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
            <!-- Segundo item do carousel -->
            <div class="carousel-item">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="./assets/img/banner_img_02.jpg" alt="">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left align-self-center">
                                <h1 class="h1 text-primary"><b>Ofertas</b> Exclusivas</h1>
                                <h3 class="h2">Descontos Imperdíveis</h3>
                                <p>
                                    Aproveite descontos exclusivos em produtos selecionados. Não perca a chance de economizar ainda mais em suas compras.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Terceiro item do carousel -->
            <div class="carousel-item">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="./assets/img/banner_img_03.jpg" alt="">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left align-self-center">
                                <h1 class="h1 text-warning"><b>Novidades</b> Chegando</h1>
                                <h3 class="h2">Produtos Recentes</h3>
                                <p>
                                    Descubra os lançamentos mais recentes e fique por dentro das novidades do mercado. Produtos novos, preços incríveis.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Quarto item do carousel -->
            <div class="carousel-item">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="./assets/img/banner_img_04.jpg" alt="">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left align-self-center">
                                <h1 class="h1 text-danger"><b>Preços</b> Imbatíveis</h1>
                                <h3 class="h2">Economize Agora</h3>
                                <p>
                                    Compare preços e aproveite as melhores ofertas do mercado. Economize sem abrir mão da qualidade.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
                <small class="small"> @php
                    echo "($categoriaNome)";
                @endphp
                </small>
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
                        <div class="card h-100 border-0 shadow-sm position-relative">
                            <!-- Imagem com contêiner relativo para posicionar os ícones -->
                            <div class="position-relative">
                                <a href="{{ route('produtos.show', $produto->id_produto) }}">
                                    <img src="{{ $produto->imagens->first() ? asset($produto->imagens->first()->imagem) : asset('default-image.jpg') }}"
                                         class="card-img-top product-image"
                                         alt="{{ $produto->produto_nome }}">
                                </a>
                                <!-- Botões de Favoritar e Alerta posicionados no canto superior direito -->
                                @auth
                                <div class="card-icons">
                                    <button class="btn {{ (isset($produto->fav) && $produto->fav) ? 'btn-danger' : 'btn-outline-danger' }} btn-sm favorite-btn" data-id="{{ $produto->id_produto }}">
                                        <i class="{{ (isset($produto->fav) && $produto->fav) ? 'fas' : 'far' }} fa-heart"></i>
                                    </button>
                                    <button class="btn {{ (isset($produto->alerta) && $produto->alerta) ? 'btn-warning' : 'btn-outline-warning' }} btn-sm alert-btn" data-id="{{ $produto->id_produto }}">
                                        <i class="{{ (isset($produto->alerta) && $produto->alerta) ? 'fas' : 'far' }} fa-bell"></i>
                                    </button>
                                </div>
                                @endauth
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-truncate">{{ $produto->produto_nome }}</h5>
                                <small>{{ $produto->loja_nome }}</small>
                                <p class="card-text text-muted small">
                                    {{ $produto->descricao_curta }}
                                </p>
                                <!-- Avaliação de Preço -->
                                @auth
                                    @if (auth()->check() && auth()->id() != $produto->id_avaliacao_user)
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
                                <ul class="list-unstyled d-flex justify-content-between align-items-center mb-1 mt-auto">
                                    <li>
                                        @php
                                            $avaliacaoMedia = Avaliacao::mediaPorPreco($produto->id_preco) ?? 0;
                                            $numAvaliacao = Avaliacao::quantidadePorPreco($produto->id_preco);
                                        @endphp
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fa{{ $i <= $avaliacaoMedia ? 's' : 'r' }} fa-star text-warning"></i>
                                        @endfor
                                    </li>
                                    <li class="text-muted">
                                        kz {{ number_format($produto->precos->first()->preco ?? 0, 2, ',', '.') }}
                                    </li>
                                </ul>
                                <!-- Número de pessoas que avaliaram -->
                                <small class="d-block text-center mb-2">
                                    @if (auth()->check() && auth()->id() == $produto->id_avaliacao_user)
                                        Você e mais {{ $numAvaliacao - 1 }}
                                    @else
                                        {{ $numAvaliacao }}
                                    @endif
                                    pessoas avaliaram
                                </small>
                                <a href="{{ route('produtos.show', $produto->id_produto) }}"
                                   class="btn btn-primary btn-sm w-100 btn-detalhes">
                                    Ver Detalhes
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">-->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Sistema de Avaliação
            const avaliacoes = document.querySelectorAll('.rating');
            avaliacoes.forEach(avaliacao => {
                const estrelas = avaliacao.querySelectorAll('.star');
                const precoId = avaliacao.getAttribute('data-preco-id');

                estrelas.forEach(estrela => {
                    estrela.addEventListener('click', () => {
                        const valor = estrela.getAttribute('data-value');
                        atualizarEstrelas(estrelas, valor);
                        enviarAvaliacao(precoId, valor);
                    });

                    estrela.addEventListener('mouseover', () => {
                        destacarEstrelas(estrelas, estrela.getAttribute('data-value'));
                    });

                    estrela.addEventListener('mouseout', () => {
                        removerDestaqueEstrelas(estrelas);
                    });
                });
            });

            // Botão Favoritar (toggle: adiciona se não estiver favoritado, remove se já estiver)
            document.querySelectorAll('.favorite-btn').forEach(button => {
                button.addEventListener('click', () => {
                    const productId = button.getAttribute('data-id');
                    // Define a URL conforme o estado atual do botão
                    const url = button.classList.contains('btn-danger')
                                ? "{{ route('favoritos.remover') }}"
                                : "{{ route('favoritos.adicionar') }}";

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ id_produto: productId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Alterna visualmente o botão Favoritar
                        if (button.classList.contains('btn-danger')) {
                            button.classList.remove('btn-danger');
                            button.classList.add('btn-outline-danger');
                        } else {
                            button.classList.remove('btn-outline-danger');
                            button.classList.add('btn-danger');
                        }
                        const icon = button.querySelector('i');
                        if (icon.classList.contains('fas')) {
                            icon.classList.remove('fas');
                            icon.classList.add('far');
                        } else {
                            icon.classList.remove('far');
                            icon.classList.add('fas');
                        }
                    });
                });
            });

            // Botão Ativar Alerta (toggle: adiciona se não estiver ativo, remove se já estiver)
            document.querySelectorAll('.alert-btn').forEach(button => {
                button.addEventListener('click', () => {
                    const productId = button.getAttribute('data-id');
                    // Define a URL conforme o estado atual do botão
                    const url = button.classList.contains('btn-warning')
                                ? "{{ route('alertas.remover') }}"
                                : "{{ route('alertas.adicionar') }}";

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ id_produto: productId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Alterna visualmente o botão de Alerta
                        if (button.classList.contains('btn-warning')) {
                            button.classList.remove('btn-warning');
                            button.classList.add('btn-outline-warning');
                        } else {
                            button.classList.remove('btn-outline-warning');
                            button.classList.add('btn-warning');
                        }
                        const icon = button.querySelector('i');
                        if (icon.classList.contains('fas')) {
                            icon.classList.remove('fas');
                            icon.classList.add('far');
                        } else {
                            icon.classList.remove('far');
                            icon.classList.add('fas');
                        }
                    });
                });
            });
        });

        function atualizarEstrelas(estrelas, valor) {
            estrelas.forEach(e => {
                if (e.getAttribute('data-value') <= valor) {
                    e.classList.add('selecionada');
                } else {
                    e.classList.remove('selecionada');
                }
            });
        }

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
            estrelas.forEach(e => e.classList.remove('destaque'));
        }

        function enviarAvaliacao(precoId, valor) {
            const url = "{{ route('produtos.avaliar') }}";
            const data = { id_preco: precoId, nota: valor };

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
            .catch(error => {
                console.error('Erro ao enviar a avaliação:', error);
            });
        }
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
            height: 250px;
            object-fit: cover;
        }
        .category-image {
            width: 200px;
            height: 200px;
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
        /* Estilos para os botões de ícones sobre a imagem */
        .card-icons {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
            display: flex;
            gap: 5px;
        }
    </style>
@endsection
