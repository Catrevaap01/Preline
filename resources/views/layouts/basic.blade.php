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

    <link rel="stylesheet" href="{{ asset('banner/styles.css') }}">
    <link rel="stylesheet" href=" {{ asset('layout/css/bootstrap.min.css') }} ">
    <link rel="stylesheet" href=" {{ asset('layout/css/templatemo.css') }} ">
    <link rel="stylesheet" href=" {{ asset('layout/css/custom.css') }} ">


    <!-- Load fonts style after rendering the layout styles -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="{{ asset('layout/css/fontawesome.min.css') }}">

    <title>{{ config('app.name', 'Preline') }}</title>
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
    <!-- End Script -->
</body>
</html>
