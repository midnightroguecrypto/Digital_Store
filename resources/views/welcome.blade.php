@extends('layouts.app')

@section('content')
<main>

    <section class="hero-section">
        <div class="container position-relative z-2">
            <div class="row align-items-center min-vh-80">
                <div class="col-lg-8">
                    <h1 class="display-3 fw-black mb-4">ЭКСТРИМ. ЭНЕРГИЯ. СПОРТ.</h1>
                    <p class="lead mb-4">Высококачественная спортивная экипировка для профессионалов и любителей. 
                    Инновационные технологии, стильный дизайн и проверенное качество.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg px-4 py-3">
                            <i class="bi bi-lightning-charge me-2"></i>В КАТАЛОГ
                        </a>
                        <a href="#" class="btn btn-outline-light btn-lg px-4 py-3">
                            <i class="bi bi-play-circle me-2"></i>СМОТРЕТЬ ОБЗОР
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="py-5">
        <div class="container">
            <h2 class="text-center section-title mb-5">ПОПУЛЯРНЫЕ КАТЕГОРИИ</h2>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <a href="#" class="category-card">
                        <div class="category-icon">
                            <i class="bi bi-person-running"></i>
                        </div>
                        <h5>Бег</h5>
                    </a>
                </div>
                <div class="col-md-3 col-6">
                    <a href="#" class="category-card">
                        <div class="category-icon">
                            <i class="bi bi-bicycle"></i>
                        </div>
                        <h5>Велоспорт</h5>
                    </a>
                </div>
                <div class="col-md-3 col-6">
                    <a href="#" class="category-card">
                        <div class="category-icon">
                            <i class="bi bi-trophy"></i>
                        </div>
                        <h5>Фитнес</h5>
                    </a>
                </div>
                <div class="col-md-3 col-6">
                    <a href="#" class="category-card">
                        <div class="category-icon">
                            <i class="bi bi-snow"></i>
                        </div>
                        <h5>Зимний спорт</h5>
                    </a>
                </div>
            </div>
        </div>
    </section>


    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h2 class="section-title mb-0">НОВЫЕ ПОСТУПЛЕНИЯ</h2>
                <a href="{{ route('catalog') }}" class="btn btn-outline-primary">
                    ВСЕ ТОВАРЫ <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="row">
                @foreach($products->take(3) as $product)
                <div class="col-md-4 mb-4">
                    <div class="product-card">
                        <div class="product-badges">
                            <span class="badge bg-accent">НОВИНКА</span>
                        </div>
                        <img src="{{ $product->image }}" class="product-img" alt="{{ $product->name }}">
                        <div class="card-body">
                            <div class="category-label">{{ $product->category }}</div>
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price">{{ number_format($product->price, 0, '', ' ') }} ₽</span>
                                <form method="POST" action="{{ route('add_buscket') }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $product->id }}">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>


    <section class="py-5">
        <div class="container">
            <h2 class="text-center section-title mb-5">ПОЧЕМУ ВЫБИРАЮТ НАС</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="feature-card text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h5>Быстрая доставка</h5>
                        <p class="text-muted">По всей России 1-3 дня</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5>Гарантия качества</h5>
                        <p class="text-muted">Официальная гарантия до 2 лет</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </div>
                        <h5>Легкий возврат</h5>
                        <p class="text-muted">Возврат в течение 30 дней</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-headset"></i>
                        </div>
                        <h5>Поддержка 24/7</h5>
                        <p class="text-muted">Круглосуточная помощь</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="cta-banner">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h3 class="mb-3">СКИДКА 20% НА ПЕРВУЮ ПОКУПКУ</h3>
                        <p class="mb-0">Зарегистрируйтесь и получите промокод на скидку</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                            ЗАРЕГИСТРИРОВАТЬСЯ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection