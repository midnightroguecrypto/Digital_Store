<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Styles -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/public/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="shortcut icon" href="{{ asset('public/img/магазин цифровых товаров (2).png') }}" type="image/x-icon">

    <style>
    
    body {
        font-family: 'Montserrat', sans-serif;
    }
    
    h1, h2, h3, h4, h5, h6 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
    }
    
  
    .sports-icon {
        font-size: 2.5rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }
    
    
    .discount-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: var(--accent-color);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        font-weight: 900;
        font-size: 0.9rem;
        z-index: 1;
    }
    
    
    .counter {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        color: var(--primary-color);
        font-size: 3rem;
    }
</style>
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
           <a href="/" class="logo-link">
    <div class="logo-wrapper">
        <img src="{{ asset('public/img/магазин цифровых товаров (2).png') }}" alt="logo">
    </div>
</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('why') }}">{{ __('О нас') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('catalog') }}">{{ __('Каталог') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('map') }}">{{ __('Где нас найти') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders') }}">{{ __('Список заказов') }}</a>
                        </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart') }}"><i class="bi bi-cart3"></i>{{ __('Корзина') }}</a>
                        </li>
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}"> <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('Войти') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}"> <i class="bi bi-person-plus me-1"></i>{{ __('Регистрация') }}</a>
                                </li>
                            @endif
                        @else
                          <li class="nav-item dropdown">
    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
        <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
    </a>

    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
        <!-- Личный кабинет -->
        <a class="dropdown-item" href="{{ route('home') }}">
            <i class="bi bi-person me-2"></i>Личный кабинет
        </a>
        @if ( Auth::check() && Auth::user()->admin )
        
              <a class="dropdown-item" href="{{ route('admin') }}">
            <i class="bi bi-person-gear me-3"></i></i>Админ панель
        </a>
        @endif
                @if ( Auth::check() && Auth::user()->role )
        
              <a class="dropdown-item" href="{{ route('sell') }}">
            <i class="bi bi-person-gear me-3"></i></i>Управление товарами
        </a>
        @endif
        <!-- Разделитель -->
        <div class="dropdown-divider"></div>
        
        <!-- Выход -->
        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
           onclick="event.preventDefault();
                     document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right me-2"></i>Выйти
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
        <main class="py-4">
            @yield('content')
        </main>

  <footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="logo-wrapper">
                    <img src="{{ asset('public/img/магазин цифровых товаров (2).png') }}" alt="logo">
                </div>
                <p class="mt-3">Цифровые товары для ваших задач: лицензионный софт, игры, подписки и многое другое. Мгновенная доставка, бессрочный доступ, регулярные обновления.</p>
                <div class="mt-3">
                    <span class="badge bg-primary me-2">24/7</span>
                    <span class="badge bg-success me-2">Мгновенная доставка</span>
                    <span class="badge bg-info">Бессрочный доступ</span>
                </div>
            </div>
            
            <div class="col-md-4 mb-4 mb-md-0">
                <h5>Контакты</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="https://yandex.ru/maps/-/CPQ5yQL1"><i class="bi bi-geo-alt me-2"></i> Онлайн-магазин, работаем по всему миру</a></li>
                    <li class="mb-2"><a href="tel:84951234567"><i class="bi bi-telephone me-2"></i> +7 (495) 123-45-67</a></li>
                    <li class="mb-2"><a href="mailto:info@digitalstore.ru"><i class="bi bi-envelope me-2"></i> info@digitalstore.ru</a></li>
                    <li class="mb-2"><a href="#"><i class="bi bi-headset me-2"></i> Поддержка 24/7</a></li>
                </ul>
            </div>
            
            <div class="col-md-4">
                <h5>Информация</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#"><i class="bi bi-shield-check me-2"></i> Гарантия возврата</a></li>
                    <li class="mb-2"><a href="#"><i class="bi bi-lock me-2"></i> Безопасная оплата</a></li>
                    <li class="mb-2"><a href="#"><i class="bi bi-truck me-2"></i> Мгновенная доставка</a></li>
                    <li class="mb-2"><a href="#"><i class="bi bi-file-text me-2"></i> Лицензионное соглашение</a></li>
                    <li class="mb-2"><a href="#"><i class="bi bi-question-circle me-2"></i> Частые вопросы</a></li>
                </ul>
            </div>
        </div>
        
        <div class="row mt-3">
            <div class="col-md-6">
                <h5>Способы оплаты</h5>
                <div class="payment-methods mt-2">
                    <i class="bi bi-credit-card fs-3 me-3" title="Банковские карты"></i>
                    <i class="bi bi-wallet2 fs-3 me-3" title="Электронные кошельки"></i>
                    <i class="bi bi-phone fs-3 me-3" title="Мобильные платежи"></i>
                    <i class="bi bi-crypto fs-3" title="Криптовалюта"></i>
                </div>
            </div>
            <div class="col-md-6 text-md-end">
                <h5>Мы в соцсетях</h5>
                <div class="social-links mt-2">
                    <a href="#" class="me-3"><i class="bi bi-chat-dots"></i></a>
                    <a href="#" class="me-3"><i class="bi bi-telegram"></i></a>
                    <a href="#" class="me-3"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="me-3"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="me-3"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-vk"></i></a>
                </div>
            </div>
        </div>
        
        <hr class="my-4">
        
        <div class="text-center">
            <p class="mb-0">&copy; {{ date('Y') }} DigitalStore. Все права защищены.</p>
            <small>Все цифровые товары лицензионные. Моментальная доставка на email.</small>
        </div>
    </div>
</footer>
    </div>
</body>
</html>
