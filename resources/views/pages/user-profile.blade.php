@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('styles')
<style>
    /* Estilos para melhorar os botões na versão responsiva */
    @media (max-width: 991.98px) {
        #profileTabsResponsive {
            display: flex;
            justify-content: space-around;
            margin-bottom: 1rem;
        }

        #profileTabsResponsive .nav-link {
            flex: 1;
            margin: 0 0.25rem;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
            background: #f8f9fa;
            color: #333;
            text-align: center;
            font-size: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        #profileTabsResponsive .nav-link.active {
            background: #007bff;
            color: #fff;
        }

        #profileTabsResponsive .nav-link i {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">
    <!-- Card de Perfil do Usuário -->
    <div class="card shadow-lg mx-4 card-profile-bottom mb-4">
        <div class="card-body p-3">
            <div class="row gx-4 align-items-center">
                <!-- Informações do Usuário -->
                <div class="col-auto my-auto">
                    <div class="h-100">
                        <h5 class="mb-1">{{ auth()->user()->nome ?? 'Nome' }}</h5>
                        <p class="mb-0 font-weight-bold text-sm">{{ auth()->user()->tipo_usuario }}</p>
                    </div>
                </div>
                <!-- Navegação para Desktop -->
                <div class="col-lg-4 col-md-6 d-none d-lg-block my-sm-auto ms-sm-auto me-sm-0 mx-auto mt-3">
                    <div class="nav-wrapper position-relative">
                        <ul class="nav nav-pills nav-fill p-1" id="profileTabsDesktop" role="tablist">
                            <li class="nav-item">
                                <a href="#" class="nav-link d-flex align-items-center justify-content-center" data-tab="favorites">
                                    <i class="ni ni-favourite-28"></i>
                                    <span class="ms-2">Favoritos</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link d-flex align-items-center justify-content-center" data-tab="alerts">
                                    <i class="ni ni-bell-55"></i>
                                    <span class="ms-2">Alertas</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Navegação para Mobile -->
                <div class="col-12 d-lg-none mt-3">
                    <ul class="nav" id="profileTabsResponsive" role="tablist">
                        <!-- Botões que serão carregados via AJAX (através do data-tab) -->
                        <li class="nav-item">
                            <a href="#" class="nav-link" data-tab="favorites">
                                <i class="ni ni-favourite-28"></i>
                                <span>Favoritos</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link" data-tab="alerts">
                                <i class="ni ni-bell-55"></i>
                                <span>Alertas</span>
                            </a>
                        </li>
                        <!-- Botão de Logout -->
                        <li class="nav-item">
                            <a href="#" class="nav-link"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Sair</span>
                            </a>
                        </li>
                        <!-- Botão de Início -->
                        <li class="nav-item">
                            <a href="/" class="nav-link">
                                <i class="fas fa-home"></i>
                                <span>Início</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Indicador de Seção -->
    <div id="sectionIndicator" class="mb-3">
        <h4>Perfil</h4>
    </div>

    <!-- Área para exibir alertas (mensagens flash, etc.) -->
    <div id="alert">
        @include('components.alert')
    </div>

    <!-- Área principal que será atualizada via AJAX -->
    <div id="mainContent" class="row">
        <!-- Conteúdo padrão: Edição do Perfil -->
        <div class="col-md-8">
            <div class="card mb-4">
                <form role="form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="card-header pb-0 d-flex align-items-center">
                        <h6 class="mb-0">Editar Perfil</h6>
                        <button type="submit" class="btn btn-primary btn-sm ms-auto">Salvar</button>
                    </div>
                    <div class="card-body">
                        <p class="text-uppercase text-sm mb-3">Informações do Usuário</p>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nome</label>
                                <input class="form-control" type="text" name="nome" value="{{ old('nome', auth()->user()->nome) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input class="form-control" type="email" name="email" value="{{ old('email', auth()->user()->email) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">BI</label>
                                <input class="form-control" type="text" name="n_bi" value="{{ old('n_bi', auth()->user()->n_bi) }}">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- Coluna Direita: Cartão com Informações do Perfil -->
        <div class="col-md-4">
            <div class="card card-profile mb-4">
                <div class="card-body pt-0">
                    <div class="row">
                        <div class="col">
                            <div class="d-flex justify-content-center mb-3">
                                <div class="text-center">
                                    <span class="text-lg font-weight-bolder d-block">Seu Código de Usuário</span>
                                    <span class="text-sm opacity-8">{{ auth()->user()->codigo_usuario }}</span>
                                </div>
                                <div class="text-center mx-4">
                                    <span class="text-lg font-weight-bolder d-block">Estado da Conta</span>
                                    @if (auth()->user()->status == 1 && !auth()->user()->email_verified_at)
                                        <span class="text-sm opacity-8" style="color:#3f8edc;">Ativada, mas não verificada</span>
                                    @elseif(auth()->user()->status == 1 && auth()->user()->email_verified_at)
                                        <span class="text-sm opacity-8" style="color: green;">Ativada, verificada</span>
                                    @elseif(auth()->user()->status == 2)
                                        <span class="text-sm opacity-8" style="color:#e6c517;">Bloqueada</span>
                                    @elseif(auth()->user()->status == 3)
                                        <span class="text-sm opacity-8" style="color: red;">Suspensa</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Espaço para outras informações, se necessário -->
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footers.auth.footer')
</div>

<!-- Formulário oculto para Logout -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<!-- Script AJAX para alternar as seções sem recarregar a página, atualizar o indicador e exibir um spinner -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Seleciona apenas os botões que possuem data-tab (ou seja, os que serão carregados via AJAX)
        const tabsMobile = document.querySelectorAll('#profileTabsResponsive .nav-link[data-tab]');
        const tabsDesktop = document.querySelectorAll('#profileTabsDesktop .nav-link[data-tab]');
        const allTabs = [...tabsMobile, ...tabsDesktop];
        const mainContent = document.getElementById('mainContent');
        const sectionIndicator = document.getElementById('sectionIndicator');

        // Mapeia os identificadores para os rótulos exibidos no indicador
        const tabLabels = {
            'profile': 'Perfil',
            'favorites': 'Favoritos',
            'alerts': 'Alertas'
        };

        // HTML do spinner (usando Bootstrap 5)
        const spinnerHtml = `
            <div class="d-flex justify-content-center align-items-center" style="min-height: 200px;">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
            </div>
        `;

        // Função para associar o listener aos botões com data-tab
        function attachTabListener(tabs) {
            tabs.forEach(tab => {
                tab.addEventListener('click', function (e) {
                    e.preventDefault();
                    // Remove a classe "active" de todos os botões e adiciona ao clicado
                    allTabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');

                    // Obtém o identificador da aba
                    const tabName = this.getAttribute('data-tab');

                    // Atualiza o indicador de seção
                    sectionIndicator.innerHTML = `<h4>${tabLabels[tabName]}</h4>`;

                    // Define a URL para a chamada AJAX de acordo com a aba selecionada
                    let url = '';
                    if (tabName === 'favorites') {
                        url = '{{ route("favoritos.busca") }}';
                    } else if (tabName === 'alerts') {
                        url = '{{ route("alertas.busca") }}';
                    }

                    if (url) {
                        // Exibe o spinner enquanto carrega o conteúdo
                        mainContent.innerHTML = spinnerHtml;

                        // Cria os dados a serem enviados na requisição
                        const formData = new FormData();
                        formData.append('tab', tabName);

                        // Realiza a requisição AJAX utilizando fetch com método POST
                        fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: formData
                        })
                        .then(response => {
                            console.log('Status da resposta:', response.status);
                            if (!response.ok) {
                                throw new Error(`Erro ${response.status}: ${response.statusText}`);
                            }
                            return response.text();
                        })
                        .then(html => {
                            console.log('Conteúdo retornado:', html);
                            mainContent.innerHTML = html;
                        })
                        .catch(error => {
                            console.error('Erro ao carregar o conteúdo:', error);
                            mainContent.innerHTML = '<div class="alert alert-danger">Erro ao carregar o conteúdo. Por favor, tente novamente.</div>';
                        });
                    }
                });
            });
        }
        attachTabListener(allTabs);
    });
</script>
@endsection
