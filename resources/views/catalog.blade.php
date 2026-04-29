@extends('layouts.app')

@section('content')
<main>
    <div class="container py-5">
        <!-- Хлебные крошки -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Главная</a></li>
                <li class="breadcrumb-item active">Каталог</li>
            </ol>
        </nav>

        <h1 class="section-title mb-4">КАТАЛОГ ТОВАРОВ</h1>

        <!-- Фильтры -->
        <div class="filter-card mb-5">
            <form method="GET" action="{{ route('catalog') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" 
                               class="form-control" 
                               name="name" 
                               placeholder="Поиск товара..."
                               value="{{ request('name') }}">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="category">
                            <option value="">Все категории</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->category_name }}" 
                                        {{ request('category') == $cat->category_name ? 'selected' : '' }}>
                                    {{ $cat->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="sort">
                            <option value="id_desc" {{ request('sort') == 'id_desc' || !request('sort') ? 'selected' : '' }}>Сначала новые</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>По возрастанию цены</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>По убыванию цены</option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>По имени (А-Я)</option>
                            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>По имени (Я-А)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">ПРИМЕНИТЬ</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Сетка товаров -->
        @if($products->count() > 0)
            <div class="row">
                @foreach($products as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="product-card h-100">
                            <!-- Бейджик наличия -->
                            @if($product->in_stock > 0)
                                <span class="badge bg-success position-absolute top-0 start-0 m-3">В НАЛИЧИИ</span>
                            @else
                                <span class="badge bg-danger position-absolute top-0 start-0 m-3">ПОД ЗАКАЗ</span>
                            @endif
                            
                            <!-- Изображение и основная информация (ссылка на товар) -->
                            <a href="{{ route('product', ['id' => $product->id]) }}" class="text-decoration-none">
                                <div class="product-image-wrapper">
                                    <img src="{{ asset($product->image) }}" 
                                         class="product-img" 
                                         alt="{{ $product->name }}"
                                         onerror="this.src='https://via.placeholder.com/300x300?text=SPORT'">
                                </div>
                                
                                <div class="card-body">
                                    <div class="category-label">{{ $product->category }}</div>
                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    
                                    <div class="specs">
                                        <small class="text-muted">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $product->country }}
                                        </small>
                                        @if($product->year)
                                            <small class="text-muted ms-2">
                                                <i class="bi bi-calendar me-1"></i>{{ $product->year }}
                                            </small>
                                        @endif
                                    </div>
                                    
                                    <div class="price-section mt-3">
                                        <div class="price">{{ number_format($product->price, 0, '', ' ') }} ₽</div>
                                        <div class="actions">
                                            <button class="btn btn-outline-primary btn-sm" onclick="event.preventDefault(); window.location.href='{{ route('product', ['id' => $product->id]) }}'">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            @if($product->in_stock > 0)
                                                <form method="POST" action="{{ route('add_buscket') }}" class="d-inline" onclick="event.stopPropagation()">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $product->id }}">
                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        <i class="bi bi-cart-plus"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </a>
                            
                            <!-- Информация о продавце (ВНЕ ссылки на товар) -->
                            <div class="seller-info-wrapper p-3 pt-0">
                                @php
                                    $hasSeller = isset($product->seller_name) && $product->seller_name;
                                    $sellerDisplay = $hasSeller ? $product->seller_name : 'Администрация';
                                    $sellerId = $product->seller_id ?? 1;
                                    $sellerData = $sellersInfo[$sellerId] ?? null;
                                @endphp
                                
                                <div class="seller-info mt-2">
                                    <small class="text-muted">
                                        <i class="bi bi-person-badge me-1"></i>
                                        Продавец: 
                                        <span class="seller-name" 
                                              style="cursor: pointer;"
                                              data-bs-toggle="modal" 
                                              data-bs-target="#sellerModal"
                                              data-seller-name="{{ $sellerDisplay }}"
                                              data-seller-registered="{{ $sellerData['registered_at'] ?? 'Неизвестно' }}"
                                              data-seller-products="{{ $sellerData['products_count'] ?? 0 }}">
                                            {{ $sellerDisplay }}
                                        </span>
                                        @if(!$hasSeller)
                                            <span class="badge bg-primary-subtle text-primary ms-1" style="font-size: 9px;">Официальный</span>
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-box-seam fs-1 text-muted mb-3 d-block"></i>
                <h4 class="text-muted">Товары не найдены</h4>
                <p class="text-muted">Попробуйте изменить параметры поиска</p>
            </div>
        @endif
    </div>
</main>

<!-- Модальное окно с информацией о продавце -->
<div class="modal fade" id="sellerModal" tabindex="-1" aria-labelledby="sellerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #6366f1, #06b6d4);">
                <h5 class="modal-title text-white" id="sellerModalLabel">
                    <i class="bi bi-person-badge me-2"></i>Информация о продавце
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="sellerModalBody">
                <!-- Данные будут вставлены через JS -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<script>
// Обработчик клика на имя продавца
document.addEventListener('DOMContentLoaded', function() {
    const sellerModal = document.getElementById('sellerModal');
    
    if (sellerModal) {
        sellerModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const sellerName = button.getAttribute('data-seller-name');
            const sellerRegistered = button.getAttribute('data-seller-registered');
            const sellerProducts = button.getAttribute('data-seller-products');
            
            const modalBody = document.getElementById('sellerModalBody');
            
            modalBody.innerHTML = `
                <div class="seller-details">
                    <div class="text-center mb-4">
                        <div class="seller-avatar mx-auto mb-3">
                            <i class="bi bi-person-circle fs-1 text-primary"></i>
                        </div>
                        <h4 class="mb-2">${sellerName}</h4>
                        <span class="badge bg-primary mt-1">Продавец</span>
                    </div>
                    
                    <div class="seller-info-list">
                        <div class="info-item mb-3">
                            <i class="bi bi-calendar text-primary me-3"></i>
                            <div>
                                <small class="text-muted d-block">На сайте с</small>
                                <strong>${sellerRegistered}</strong>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <i class="bi bi-box-seam text-primary me-3"></i>
                            <div>
                                <small class="text-muted d-block">Всего товаров</small>
                                <strong>${sellerProducts} шт.</strong>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
    }
});
</script>

@endsection