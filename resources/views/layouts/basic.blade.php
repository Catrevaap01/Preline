@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

     <!--favicone-->
     <link rel="icon" href="{{ asset('favicon.svg') }}" sizes="512x512" type="image/svg">
     <!--Estilo-->
    @stack('styles')

    <link rel="stylesheet" href=" {{ asset('layout/css/bootstrap.min.css') }} ">
    <link rel="stylesheet" href=" {{ asset('layout/css/templatemo.css') }} ">
    <link rel="stylesheet" href=" {{ asset('layout/css/custom.css') }} ">


    <!-- Load fonts style after rendering the layout styles -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="{{ asset('layout/css/fontawesome.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('banner/styles.css') }}">

    <title>{{ config('app.name', 'Preline') }}</title>

    <style>
    /* Reset básico */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Configuração do body para Flexbox */
body {
    display: flex;
    flex-direction: column;
    min-height: 100vh; /* Garante que o body tenha pelo menos a altura total da janela */
}

/* Estilos para header, main e footer */
header,
footer {
    background-color: #f8f9fa;
    padding: 1rem 0;
}

main {
    flex: 1; /* Ocupa o espaço disponível entre header e footer */
    padding: 2rem 0;
}

/* Centralizando o conteúdo */
header .container,
main .container,
footer .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

    </style>
</head>
<body>
    <x-banner_cadastro_loja />
    <x-header />
    <main>
        @yield('content')
    </main>
    <x-footer />

    <!-- Script -->
    <script src="{{asset('layout/js/jquery-1.11.0.min.js') }}"></script>
    <script src="{{asset('layout/js/jquery-migrate-1.2.1.min.js') }}"></script>
    <script src="{{asset('layout/js/bootstrap.bundle.min.js') }} "></script>
    <script src="{{asset('layout/js/templatemo.js') }}"></script>
    <script src="{{asset('layout/js/custom.js') }}"></script>
    <script src="{{ asset('banner/script.js')}}"></script>
    <!-- End Script -->
</body>
</html>
