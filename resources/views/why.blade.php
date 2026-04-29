@extends('layouts.app')

@section('content')

<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="row align-items-center" style="min-height: 80vh;">
            <div class="col-lg-8">
                <h1 class="display-1 fw-bold mb-4">ЦИФРОВЫЕ РЕШЕНИЯ. ДОСТУП МГНОВЕННО. РЕЗУЛЬТАТ СЕЙЧАС.</h1>
                <p class="lead mb-4">Профессиональные курсы, готовые шаблоны, софт и инструменты для ваших задач.  
                Моментальная доставка, бессрочный доступ и регулярные обновления.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg px-4 py-3">
                        <i class="bi bi-cloud-download me-2"></i>СМОТРЕТЬ ВСЕ ТОВАРЫ
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="mb-0">НОВЫЕ ПОСТУПЛЕНИЯ</h2>
            <a href="{{ route('catalog') }}" class="btn btn-outline-primary">
                ВСЕ ТОВАРЫ <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        <div class="row">
            @foreach($products->take(3) as $product)
            <div class="col-md-4 mb-4">
                <a href="{{ route('product', ['id' => $product->id]) }}" class="text-decoration-none text-dark">
                    <div class="bg-white rounded shadow-sm h-100 d-flex flex-column">
                        <div class="position-relative">
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2">НОВИНКА</span>
                        </div>
                        <img src="{{ $product->image }}" class="w-100" style="height: 200px; object-fit: cover;" alt="{{ $product->name }}">
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="small text-primary mb-2">{{ $product->category }}</div>
                            <h5 class="mb-2">{{ $product->name }}</h5>
                            <p class="text-muted small flex-grow-1">{{ Str::limit($product->description, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="h5 mb-0 text-primary">{{ number_format($product->price, 0, '', ' ') }} ₽</span>
                                <form method="POST" action="{{ route('add_buscket') }}" onclick="event.stopPropagation()">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $product->id }}">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">ПОПУЛЯРНЫЕ КАТЕГОРИИ</h2>
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <a href="{{ route('catalog', ['category' => 'Софт и скрипты']) }}" class="text-decoration-none text-dark text-center d-block">
                    <div class="bg-light p-4 rounded mb-2">
                        <i class="bi bi-code-slash fs-1"></i>
                    </div>
                    <h5>Софт и скрипты</h5>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="{{ route('catalog', ['category' => 'Подписки и ПО']) }}" class="text-decoration-none text-dark text-center d-block">
                    <div class="bg-light p-4 rounded mb-2">
                        <i class="bi bi-cloud-check fs-1"></i>
                    </div>
                    <h5>Подписки и ПО</h5>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="{{ route('catalog', ['category' => 'Игры и развлечения']) }}" class="text-decoration-none text-dark text-center d-block">
                    <div class="bg-light p-4 rounded mb-2">
                        <i class="bi bi-joystick fs-1"></i>
                    </div>
                    <h5>Игры и развлечения</h5>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="{{ route('catalog', ['category' => 'Музыка и аудио']) }}" class="text-decoration-none text-dark text-center d-block">
                    <div class="bg-light p-4 rounded mb-2">
                        <i class="bi bi-music-note-beamed fs-1"></i>
                    </div>
                    <h5>Музыка и аудио</h5>
                </a>
            </div>
        </div>
    </div>
</section>

@auth
@else
<section class="py-5 bg-primary">
    <div class="container">
        <div class="row align-items-center text-white">
            <div class="col-lg-8">
                <h3 class="mb-3">СКИДКА 20% НА ПЕРВУЮ ПОКУПКУ</h3>
                <p class="mb-0">Зарегистрируйтесь и получите промокод на скидку</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                    ЗАРЕГИСТРИРОВАТЬСЯ
                </a>
            </div>
        </div>
    </div>
</section>
@endauth

<section class="py-5">
    <div class="container">
        <h2 class="text-center section-title mb-5">ПОЧЕМУ ВЫБИРАЮТ НАС</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="bi bi-cloud-download fs-1"></i>
                    <h5>Мгновенная доставка</h5>
                    <p class="text-muted">Скачивание сразу после оплаты</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="bi bi-infinity fs-1"></i>
                    <h5>Бессрочный доступ</h5>
                    <p class="text-muted">Покупаете — остаётся навсегда</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="bi bi-shield-lock fs-1"></i>
                    <h5>Безопасная покупка</h5>
                    <p class="text-muted">Защита платежей и данных</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="bi bi-question-circle fs-1"></i>
                    <h5>Поддержка 24/7</h5>
                    <p class="text-muted">Поможем с выбором и установкой</p>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">ОТЗЫВЫ О НАШЕЙ КОМПАНИИ</h2>
        
        @if($reviews->count() > 0)
        <div class="row">
            @foreach($reviews->take(3) as $review)
            <div class="col-md-4 mb-4">
                <div class="bg-white rounded shadow-sm p-4 h-100">
                    <div class="text-center mb-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            {{ mb_strtoupper(mb_substr($review->name, 0, 1, 'UTF-8'), 'UTF-8') }}
                        </div>
                    </div>
                    <div class="text-center mb-2">
                        <span class="badge bg-secondary">ОТЗЫВ</span>
                    </div>
                    <h5 class="text-center mb-3">{{ $review->name }}</h5>
                    <p class="text-muted">{{ Str::limit($review->message, 100) }}</p>
                    <hr>
                    <div class="small text-muted">
                        @if($review->email)
                        <div><i class="bi bi-envelope me-2"></i>{{ $review->email }}</div>
                        @endif
                        <div class="mt-1"><i class="bi bi-calendar me-2"></i>{{ $review->created_at }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('sendReviews') }}" class="btn btn-primary btn-lg">
                ОСТАВИТЬ ОТЗЫВ <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        @else
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle me-2"></i>
            Отзывов пока нет. Будьте первым!
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('sendReviews') }}" class="btn btn-primary btn-lg">
                ОСТАВИТЬ ОТЗЫВ <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        @endif
    </div>
</section>

@endsection