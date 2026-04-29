@extends('layouts.app')

@section('content')
<main>
    <div class="container py-5">
        <h1 class="section-title mb-5">КОРЗИНА</h1>

        @if($cart->count() == 0)
            <!-- Пустая корзина -->
            <div class="empty-cart text-center py-5">
                <div class="empty-icon mb-4">
                    <i class="bi bi-cart-x display-1 text-muted"></i>
                </div>
                <h3 class="mb-3">КОРЗИНА ПУСТА</h3>
                <p class="text-muted mb-4">Добавьте товары из каталога, чтобы сделать заказ</p>
                <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-arrow-left me-2"></i>ПЕРЕЙТИ В КАТАЛОГ
                </a>
            </div>
        @else
            <div class="row">
                <!-- Товары -->
                <div class="col-lg-8">
                    <div class="cart-items">
                        @foreach($cart as $item)
                        <div class="cart-item-card mb-4">
                            <div class="row align-items-center">
                                <!-- Изображение -->
                                <div class="col-md-2 mb-3 mb-md-0">
                                    <div class="cart-item-image">
                                        <img src="{{ asset($item->image) }}" 
                                             alt="{{ $item->name }}"
                                             class="img-fluid rounded">
                                    </div>
                                </div>
                                
                                <!-- Информация -->
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <h5 class="mb-1">{{ $item->name }}</h5>
                                    <p class="text-muted small mb-2">{{ $item->model }}</p>
                                    @if($item->in_stock > 0)
                                        <span class="badge bg-success">В наличии</span>
                                    @else
                                        <span class="badge bg-danger">Нет в наличии</span>
                                    @endif
                                </div>
                                
                                <!-- Количество -->
                                <div class="col-md-3 mb-3 mb-md-0">
                                    <div class="quantity-controls">
                                        <form method="POST" action="{{ route('update.quantity') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item->product_id }}">
                                            <input type="hidden" name="count" value="{{ $item->count - 1 }}">
                                            <button type="submit" class="quantity-btn" {{ $item->count <= 1 ? 'disabled' : '' }}>
                                                <i class="bi bi-dash"></i>
                                            </button>
                                        </form>
                                        
                                        <span class="mx-3 fw-bold">{{ $item->count }} шт.</span>
                                        
                                        <form method="POST" action="{{ route('update.quantity') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item->product_id }}">
                                            <input type="hidden" name="count" value="{{ $item->count + 1 }}">
                                            <button type="submit" class="quantity-btn" {{ $item->count >= $item->in_stock ? 'disabled' : '' }}>
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        Осталось: {{ $item->in_stock }} шт.
                                    </small>
                                </div>
                                
                                <!-- Цена -->
                                <div class="col-md-2 mb-3 mb-md-0">
                                    <div class="cart-item-price">
                                        <div class="price">{{ number_format($item->price * $item->count, 0, '', ' ') }} ₽</div>
                                        @if($item->count > 1)
                                            <small class="text-muted">
                                                {{ number_format($item->price, 0, '', ' ') }} ₽ × {{ $item->count }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Удалить -->
                                <div class="col-md-1">
                                    <form method="POST" action="{{ route('remove') }}">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $item->product_id }}">
                                        <button type="submit" class="btn btn-link text-danger p-0">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Действия -->
                    <div class="cart-actions mt-4">
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('catalog') }}" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-left me-2"></i>ПРОДОЛЖИТЬ ПОКУПКИ
                            </a>
                            <form method="POST" action="{{ route('remove_add') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash me-2"></i>ОЧИСТИТЬ КОРЗИНУ
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Итоги -->
                <div class="col-lg-4">
                    <div class="order-summary-card">
                        <h5 class="mb-4">ИТОГИ ЗАКАЗА</h5>
                        
                        <div class="summary-details">
                            @php
                                $subtotal = 0;
                                $totalItems = 0;
                                foreach($cart as $item) {
                                    $subtotal += $item->price * $item->count;
                                    $totalItems += $item->count;
                                }
                            @endphp
                            
                            <div class="summary-item">
                                <span>Товары ({{ $totalItems }} шт.)</span>
                                <span>{{ number_format($subtotal, 0, '', ' ') }} ₽</span>
                            </div>
                            
                            <div class="summary-item">
                                <span>Доставка</span>
                                <span class="text-success">БЕСПЛАТНО</span>
                            </div>
                            
                            <div class="summary-divider"></div>
                            
                            <div class="summary-total">
                                <span>ИТОГО:</span>
                                <span class="total-price">{{ number_format($subtotal, 0, '', ' ') }} ₽</span>
                            </div>
                        </div>

                        <!-- Кнопка оформления -->
                        <div class="d-grid mt-4">
                            <a href="{{ route('add_order') }}" class="btn btn-primary btn-lg">
                                ОФОРМИТЬ ЗАКАЗ
                            </a>
                        </div>

                        <!-- Информация -->
                        <div class="order-info mt-4">
                            <div class="info-item">
                                <i class="bi bi-shield-check text-primary"></i>
                                <span>Безопасная оплата</span>
                            </div>
                            <div class="info-item">
                                <i class="bi bi-arrow-counterclockwise text-primary"></i>
                                <span>Возврат в течение 30 дней</span>
                            </div>
                            <div class="info-item">
                                <i class="bi bi-headset text-primary"></i>
                                <span>Поддержка 24/7</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</main>
@endsection