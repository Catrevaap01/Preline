<!-- Header -->
<header>
    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">

            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>

            <!-- Novo Botão para abrir/fechar o menu responsivo -->
            <button id="customMenuToggle" class="btn btn-outline-secondary d-lg-none" type="button">
                <i class="fas fa-bars"></i>
            </button>

            <div class="align-self-center collapse navbar-collapse flex-fill d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                <div class="flex-fill">
                    <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="/"><i class="fas fa-home"></i> Início</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('produto.index') }}"><i class="fas fa-box"></i> Produtos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('sobre.index') }}"><i class="fas fa-info-circle"></i> Sobre</a>
                        </li>

                        <!-- Item de Menu para Busca Mobile -->
                        <li class="nav-item d-lg-none">
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#templatemo_search">
                                <i class="fas fa-search"></i> Buscar
                            </a>
                        </li>

                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login.perform') }}">Entrar</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('registared') }}">Registrar</a>
                            </li>
                        @endguest
                    </ul>
                </div>

                <div class="navbar align-self-center d-flex">
                    <!-- Campo de Busca (Desktop) - Oculto no Mobile -->
                    <a class="nav-icon d-none d-lg-inline" href="#" data-bs-toggle="modal" data-bs-target="#templatemo_search">
                        <i class="fa fa-fw fa-search text-dark mr-2"></i>
                    </a>
                    <!-- Ícones de Usuário -->
                    @auth
                        <a class="nav-icon position-relative text-decoration-none" href="{{ route('profile') }}" title="Ver Perfil">
                            <i class="fa fa-fw fa-user text-dark mr-3"></i>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link nav-icon position-relative text-decoration-none" title="Terminar Sessão">
                                <i class="fas fa-sign-out-alt text-dark"></i>
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

        </div>
    </nav>
</header>
<!-- Fim do Header -->

<!-- Modal de Busca -->
<div class="modal fade bg-white" id="templatemo_search" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <!-- Conteúdo do Modal -->
        <div class="modal-content">
            <!-- Cabeçalho do Modal -->
            <div class="modal-header border-0">
                <h5 class="modal-title">Buscar Produtos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <!-- Corpo do Modal -->
            <div class="modal-body">
                <!-- Formulário de Busca -->
                <form id="formBusca" action="" method="get">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="inputModalSearch" name="pesquisa" placeholder="Buscar produtos...">
                        <button type="submit" class="btn btn-success" id="btnSubmit">
                            <i class="fa fa-fw fa-search text-white"></i>
                        </button>
                    </div>
                </form>
                <!-- Indicador de Carregamento -->
                <div id="spinner" class="text-center my-3" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
                <!-- Div de Resultados -->
                <div id="resultado"></div>
            </div>
        </div>
    </div>
</div>
<!-- Fim do Modal de Busca -->

<!-- Scripts -->
<!-- Dependências do Bootstrap e Font Awesome -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script para a funcionalidade do novo botão de menu responsivo -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var menuElement = document.getElementById('templatemo_main_nav');
        var bsCollapse = new bootstrap.Collapse(menuElement, {
            toggle: false
        });
        document.getElementById('customMenuToggle').addEventListener('click', function() {
            bsCollapse.toggle();
        });
    });
</script>

<!-- JavaScript de Busca -->
<script>
    document.getElementById('btnSubmit').addEventListener('click', (e) => {
        e.preventDefault();
    });

    // Aguarda o carregamento do DOM para o script de busca
    document.addEventListener('DOMContentLoaded', function() {
        // Captura o campo de entrada da pesquisa
        const inputBusca = document.getElementById('inputModalSearch');
        const resultadoDiv = document.getElementById('resultado');
        const spinner = document.getElementById('spinner');

        // Função de debounce
        function debounce(func, wait) {
            let timeout;
            return function(...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        // Função debounce para a busca
        const debouncedBuscarProdutos = debounce(buscarProdutos, 300); // Espera 300ms após o último evento

        // Evento de input
        inputBusca.addEventListener('input', function() {
            const termoBusca = inputBusca.value.trim();
            if (termoBusca !== '') {
                debouncedBuscarProdutos(termoBusca);
            } else {
                limparResultados();
            }
        });

        // Evento de focus
        inputBusca.addEventListener('focus', function() {
            const termoBusca = inputBusca.value.trim();
            if (termoBusca !== '') {
                debouncedBuscarProdutos(termoBusca);
            }
        });

        // Função para limpar os resultados
        function limparResultados() {
            resultadoDiv.innerHTML = '';
        }

        // Função para buscar produtos via AJAX
        function buscarProdutos(termo) {
            const url = '{{ route('produtos.busca') }}'; // URL da rota que retorna os produtos em JSON

            // Exibe o spinner
            spinner.style.display = 'block';

            fetch(url + '?pesquisa=' + encodeURIComponent(termo), {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
            })
            .then(response => {
                // Oculta o spinner
                spinner.style.display = 'none';

                if (!response.ok) {
                    throw new Error('Erro na requisição');
                }
                return response.json();
            })
            .then(data => {
                console.log(data);
                exibirResultados(data);
            })
            .catch(error => {
                console.error('Erro ao buscar produtos:', error);
                limparResultados();
                // Exibe mensagem de erro
                resultadoDiv.innerHTML = '<p>Ocorreu um erro na busca. Tente novamente.</p>';
            });
        }

        // Função para exibir os resultados
        function exibirResultados(produtos) {
            resultadoDiv.innerHTML = ''; // Limpa os resultados anteriores

            if (produtos.length === 0) {
                resultadoDiv.innerHTML = '<p>Nenhum produto encontrado.</p>';
                return;
            }

            // Cria um contêiner para os resultados
            const lista = document.createElement('div');
            lista.className = 'list-group';

            produtos.forEach(produto => {
                // Cria o item da lista
                const item = document.createElement('div');
                item.className = 'list-group-item list-group-item-action';

                // Cria o layout com imagem à esquerda e informações à direita
                const container = document.createElement('div');
                container.className = 'd-flex align-items-center';

                // Imagem do Produto
                const img = document.createElement('img');
                img.src = `{{ asset('') }}${produto.imagem}`;
                img.alt = produto.produto_nome;
                img.className = 'img-thumbnail me-3';
                img.style.width = '80px';
                img.style.height = '80px';
                img.style.objectFit = 'cover';

                // Informações do Produto
                const info = document.createElement('div');
                info.className = 'd-flex flex-column';

                // Nome do Produto
                const nomeProduto = document.createElement('h6');
                nomeProduto.className = 'mb-1';
                nomeProduto.textContent = produto.produto_nome;

                // Preço do Produto
                const precoProduto = document.createElement('p');
                precoProduto.className = 'mb-1 text-primary';
                precoProduto.textContent = 'kz ' + Number(produto.preco).toFixed(2).replace('.', ',');

                // Loja do Produto
                const lojaProduto = document.createElement('small');
                lojaProduto.className = 'text-muted';
                lojaProduto.textContent = produto.loja_nome;

                // Adiciona elementos ao container de informações
                info.appendChild(nomeProduto);
                info.appendChild(precoProduto);
                info.appendChild(lojaProduto);

                // Adiciona imagem e informações ao container principal
                container.appendChild(img);
                container.appendChild(info);

                // Adiciona o container ao item da lista
                item.appendChild(container);

                // Torna o item clicável, levando à página do produto
                item.addEventListener('click', function() {
                    window.location.href = '/produto/' + produto.id_produto;
                });

                // Adiciona o item à lista
                lista.appendChild(item);
            });

            // Adiciona a lista à div de resultados
            resultadoDiv.appendChild(lista);
        }
    });
</script>

<style>
/* Estilização do Modal de Busca */
#resultado {
    max-height: 400px;
    overflow-y: auto;
    margin-top: 1rem;
}

.list-group-item {
    cursor: pointer;
}

.list-group-item:hover {
    background-color: #f8f9fa;
}

#resultado img {
    width: 80px;
    height: 80px;
    object-fit: cover;
}

@media screen and (max-width: 576px) {
    /* Ajustes para telas menores */
    #resultado {
        max-height: 60vh;
    }
}
</style>
