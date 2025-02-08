@php
     // Pega o caminho completo da URL
     $path = Request::path();

// Divide a URL em partes e pega o último segmento
$segments = explode('/', $path);
$first = array_shift($segments); // Remove o primeiro segmento (por exemplo: 'admin')
$breadcrumb = end($segments); // Pega o último segmento (por exemplo: 'loja')
@endphp

<div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="/" class="logo">
            <x-application-logo class="w-20 h-20 fill-current text-gray-500 navbar-brand" />
        </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item active">
                <a
                  href="{{ route('loja.painel') }}"
                  class="collapsed"
                  aria-expanded="false"
                >
                  <i class="fas fa-home"></i>
                  <p>Painel</p>
                  <!--<span class="caret"></span>-->
                </a>
                <!--<div class="collapse" id="dashboard">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="{{ route('loja.painel') }}">
                        <span class="sub-item">loja</span>
                      </a>
                    </li>
                  </ul>
                </div>-->
              </li>

              </li>
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#base">
                  <i class="fas fa-layer-group"></i>
                  <p>Gerenciar</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="base">
                  <ul class="nav nav-collapse">
                      <li>
                          <a href="{{route('loja.produto')}}">
                              <span class="sub-item">Produtos</span>
                            </a>
                        </li>
                        <li>
                          <a href="">
                            <span class="sub-item">Promocoes</span>
                          </a>
                        </li>
                  </ul>
                </div>
              </li>
              <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-left me-2"></i>Sair
                                    </button>
                                </form>
                            </li>
            </ul>
          </div>
        </div>
      </div>
      <!-- End Sidebar -->

      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="index.html" class="logo">
                <img
                  src="assets/img/kaiadmin/logo_light.svg"
                  alt="navbar brand"
                  class="navbar-brand"
                  height="20"
                />
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>

        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h3 class="fw-bold mb-3">
                {{ucfirst($first) }} ->
            {{ ucfirst($breadcrumb) }}</h3>
            </div>
