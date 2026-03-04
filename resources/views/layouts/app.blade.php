<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Спортмастер</title>

    <!-- Scripts -->
    <script src="{{ asset('public/assets/js/bootstrap.bundle.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('public/assets/css/bootstrap.css') }}" rel="stylesheet">
    <style>
        html, body { height: 100%; margin: 0; }
        #app { display: flex; flex-direction: column; min-height: 100vh; }
        main { flex: 1 0 auto; }
        footer { flex-shrink: 0; }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" style="margin-right: 5rem;" href="{{ url('/') }}">
                    Спортмастер
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('catalog') }}">{{ __('Каталог') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('geo') }}">{{ __('Где нас найти') }}</a>
                        </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Вход') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Регистрация') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    @if(Auth::user()->role == 'admin')
                                        <a class="dropdown-item" href="{{ route('admin.index') }}">Админ-панель</a>
                                    @else
                                        <a class="dropdown-item" href="{{ route('profile') }}">Профиль</a>
                                        <a class="dropdown-item" href="{{ route('cart.index') }}">Корзина</a>
                                    @endif

                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Выйти
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>

        <footer class="bg-dark text-white mt-5 py-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <h5>Спортмастер</h5>
                        <p>Ваш надежный магазин спортивных товаров с 2010 года.</p>
                    </div>
                    <div class="col-md-4">
                        <h5>Навигация</h5>
                        <ul class="list-unstyled">
                            <li><a href="{{ route('home') }}" class="text-white text-decoration-none">Главная</a></li>
                            <li><a href="{{ route('catalog') }}" class="text-white text-decoration-none">Каталог</a></li>
                            <li><a href="{{ route('geo') }}" class="text-white text-decoration-none">Где нас найти</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h5>Контакты</h5>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-telephone"></i> +7950 173 40 18</li>
                            <li><i class="bi bi-envelope"></i> romapesterevvv@gmail.com</li>
                            <li><i class="bi bi-geo-alt"></i> г. Ижевск, ул. Пушкинская, 138</li>
                        </ul>
                    </div>
                </div>
                <hr class="bg-light">
                <div class="text-center">
                    <p class="mb-0"> 2026 Спортмастер. Все права защищены.</p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>