@extends('layouts.app')

@section('content')
<main>
    <div class="container py-5">

        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Главная</a></li>
                <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Каталог</a></li>
                <li class="breadcrumb-item active">{{ $product[0]->name }}</li>
            </ol>
        </nav>

        <div class="row">

            <div class="col-lg-6">
                <div class="product-gallery">
                    <div class="main-image mb-4">
                        <img src="{{ asset($product[0]->image) }}" 
                             class="img-fluid rounded" 
                             alt="{{ $product[0]->name }}"
                             id="mainImage">
                    </div>
                        <div class="col-lg-12">
        <div class="product-description-box">
            <div class="col-12">
                <div class="product-description">
                    <h3 class="mb-4">ОПИСАНИЕ ТОВАРА</h3>
                    <div class="description-content">
                        <p>{{ $product[0]->description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
                </div>
            </div>


            <div class="col-lg-6">
                <div class="product-info">

                    <div class="product-badges mb-3">
                        @if($product[0]->in_stock > 0)
                            <span class="badge bg-success me-2">В НАЛИЧИИ</span>
                        @else
                            <span class="badge bg-danger me-2">ПОД ЗАКАЗ</span>
                        @endif
                        <span class="badge bg-primary">{{ $product[0]->category }}</span>
                    </div>


                    <h1 class="product-title mb-3">{{ $product[0]->name }}</h1>
                    

                    <div class="model mb-3">
                        <span class="text-muted">Название:</span>
                        <strong>{{ $product[0]->model }}</strong>
                    </div>


                    <div class="price-section mb-4">
                        <div class="price">{{ number_format($product[0]->price, 0, '', ' ') }} ₽</div>
                    </div>

                    <div class="specs-card mb-4">
                        <h5 class="mb-3">ХАРАКТЕРИСТИКИ</h5>
                        <div class="row">
                            <div class="col-6 mb-2">
                                <strong>Страна выпуска:</strong> {{ $product[0]->country }}
                            </div>
                            <div class="col-6 mb-2">
                                <strong>Год выпуска:</strong> {{ $product[0]->year }}
                            </div>
                            <div class="col-6 mb-2">
                                <strong>В наличии:</strong> {{ $product[0]->in_stock }} шт.
                            </div>
                            <div class="col-6 mb-2">
                                <strong>Категория:</strong> {{ $product[0]->category }}
                            </div>
                        </div>
                    </div>


                    <div class="add-to-cart-card">
                        <div class="mb-4">
                            <label class="form-label">КОЛИЧЕСТВО:</label>
                            <div class="quantity-controls">
                                <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" 
                                       class="quantity-input" 
                                       id="quantity" 
                                       value="1" 
                                       min="1" 
                                       max="{{ $product[0]->in_stock }}">
                                <button type="button" class="quantity-btn" onclick="changeQuantity(1)">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                            <small class="text-muted">Доступно: {{ $product[0]->in_stock }} шт.</small>
                        </div>

                        <div class="d-grid gap-3">
                            @if($product[0]->in_stock > 0)
                               <form method="POST" action="{{ route('add_buscket') }}" id="addToCartForm">
    @csrf
    <input type="hidden" name="id" value="{{ $product[0]->id }}">
    <input type="hidden" name="quantity" id="quantityValue" value="1">
    <button type="submit" class="btn btn-primary btn-lg">
        <i class="bi bi-cart-plus me-2"></i>ДОБАВИТЬ В КОРЗИНУ
    </button>
</form>
                            @else
                                <button class="btn btn-secondary btn-lg" disabled>
                                    <i class="bi bi-cart-x me-2"></i>НЕТ В НАЛИЧИИ
                                </button>
                            @endif
                            <a href="{{ route('catalog') }}" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-arrow-left me-2"></i>ВЕРНУТЬСЯ В КАТАЛОГ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


<div class="row mt-5">
    <div class="col-12">

        
        @if(session('success'))
            <div class="notification-success mb-3">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="notification-error mb-3">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ session('error') }}
            </div>
        @endif
    </div>

    <div class="col-lg-12">
                <div class="reviews-header-section mb-4">
            <h3 class="reviews-main-title">Отзывы покупателей</h3>
            
            @if($reviews->count() > 0)
                <div class="reviews-summary-box">
                    <span class="reviews-total-count">
                        {{ $reviews->count() }} {{ trans_choice('отзыв|отзыва|отзывов', $reviews->count()) }}
                    </span>
                </div>
            @endif
        </div>
        <div class="reviews-sidebar">

            <div class="reviews-list">
                @forelse($reviews as $review)
                    <div class="review-item mb-3">
                        <div class="review-header">
                            <div class="user-avatar-small">
                                {{ mb_strtoupper(mb_substr($review->user_name, 0, 1, 'UTF-8'), 'UTF-8') }}
                            </div>
                            <div class="user-info">
                                <h6 class="user-name-small mb-0">{{ $review->user_name }}</h6>
                                <div class="review-rating-small">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <span class="star-filled-small">★</span>
                                        @else
                                            <span class="star-empty-small">☆</span>
                                        @endif
                                    @endfor
                                    <span class="rating-value-small">{{ $review->rating }}/5</span>
                                </div>
                            </div>
                        </div>
                        <p class="review-text-small mt-2 mb-2">{{ Str::limit($review->review_text, 80) }}</p>
                        <div class="review-footer-small">
                            <span class="review-date-small">{{ $review->created_at }}</span>
                        </div>
                    </div>
                @empty
                    <div class="no-reviews-small">
                        <i class="bi bi-chat-square-text"></i>
                        <p>Пока нет отзывов</p>
                    </div>
                @endforelse
            </div>
            

            @auth
                <div class="text-center mt-4">
                    <button type="button" class="open-review-form-btn" id="openReviewFormBtn">
                        <i class="bi bi-pencil-square me-2"></i>Оставить отзыв
                    </button>
                </div>
                

                <div class="review-form-sidebar mt-3" id="reviewFormSidebar" style="display: none;">
                    <form action="{{ route('product.review', $product[0]->id) }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label-sm">Оценка *</label>
                            <div class="stars-sidebar">
                                @for($i = 1; $i <= 5; $i++)
                                    <input type="radio" 
                                           name="rating" 
                                           id="sidebarStar{{ $i }}" 
                                           value="{{ $i }}" 
                                           class="star-radio-sidebar"
                                           required>
                                    <label for="sidebarStar{{ $i }}" class="star-label-sidebar">★</label>
                                @endfor
                            </div>
                            <div class="rating-text-sidebar">
                                <span id="sidebarRatingText">Выберите оценку</span>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="review_text" class="form-label-sm">Текст отзыва *</label>
                            <textarea class="form-control form-control-sm" 
                                      id="review_text_sidebar" 
                                      name="review_text" 
                                      rows="3" 
                                      required
                                      placeholder="Ваш отзыв..."></textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="closeReviewFormSidebar">
                                Отмена
                            </button>
                            <button type="submit" class="btn btn-sm btn-primary">
                                Отправить
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="auth-notice-small mt-3">
                    <a href="{{ route('login') }}" class="login-link-small">Войдите</a>, чтобы оставить отзыв
                </div>
            @endauth
        </div>
    </div>
</div>

    

                    
           


        <div class="row mt-5">
            <div class="col-12">
                <div class="specifications-card">
                    <h3 class="mb-4">ТЕХНИЧЕСКИЕ ХАРАКТЕРИСТИКИ</h3>
                    <div class="table-responsive">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td width="30%"><strong>Издатель</strong></td>
                                    <td>{{ $product[0]->country }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Год выпуска</strong></td>
                                    <td>{{ $product[0]->year }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Название</strong></td>
                                    <td>{{ $product[0]->model }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</main>

<script>

function changeQuantity(change) {
    console.log('changeQuantity вызвана с параметром:', change);
    
    const input = document.getElementById('quantity');
    const hiddenQuantity = document.getElementById('quantityValue');
    
    if (!input || !hiddenQuantity) {
        console.error('Элементы quantity не найдены!');
        return;
    }
    
    const max = parseInt(input.max) || 999;
    let value = parseInt(input.value) || 1;
    
    console.log('Текущее значение:', value);
    
    value += change;
    
    if (value < 1) value = 1;
    if (value > max) value = max;
    
    input.value = value;
    hiddenQuantity.value = value;
    
    console.log('Новое значение:', value);
    console.log('Скрытое поле обновлено:', hiddenQuantity.value);
}


const quantityInput = document.getElementById('quantity');
if (quantityInput) {
    quantityInput.addEventListener('input', function() {
        console.log('Ручной ввод');
        
        const hiddenQuantity = document.getElementById('quantityValue');
        if (!hiddenQuantity) return;
        
        let value = parseInt(this.value) || 1;
        const max = parseInt(this.max) || 999;
        
        if (value < 1) value = 1;
        if (value > max) value = max;
        
        this.value = value;
        hiddenQuantity.value = value;
        
        console.log('Значение после ручного ввода:', value);
    });
}


const addToCartForm = document.getElementById('addToCartForm');
if (addToCartForm) {
    addToCartForm.addEventListener('submit', function(e) {
        console.log('Форма отправляется');
        
        const quantity = document.getElementById('quantity');
        const hiddenQuantity = document.getElementById('quantityValue');
        
        if (quantity && hiddenQuantity) {

            hiddenQuantity.value = quantity.value;
            
            console.log('Количество из поля:', quantity.value);
            console.log('Значение скрытого поля перед отправкой:', hiddenQuantity.value);
            

            if (hiddenQuantity.value === '1' && quantity.value !== '1') {
                console.warn('Значение не обновилось! Принудительно устанавливаем:', quantity.value);
                hiddenQuantity.value = quantity.value;
            }
        } else {
            console.error('Элементы quantity не найдены при отправке!');
        }
    });
}


document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM загружен');
    

    const quantityInput = document.getElementById('quantity');
    const hiddenQuantity = document.getElementById('quantityValue');
    
    if (quantityInput && hiddenQuantity) {
        hiddenQuantity.value = quantityInput.value;
        console.log('Начальная инициализация:', quantityInput.value);
    } else {
        console.error('Элементы quantity не найдены при инициализации!');
    }


    const openBtn = document.getElementById('openReviewFormBtn');
    const closeBtn = document.getElementById('closeReviewFormSidebar');
    const reviewForm = document.getElementById('reviewFormSidebar');
    
    if (openBtn && reviewForm) {
        openBtn.addEventListener('click', function() {
            reviewForm.style.display = 'block';
            openBtn.style.display = 'none';
        });
    }
    
    if (closeBtn && reviewForm && openBtn) {
        closeBtn.addEventListener('click', function() {
            reviewForm.style.display = 'none';
            openBtn.style.display = 'block';
        });
    }
    

    const sidebarStars = document.querySelectorAll('.star-radio-sidebar');
    const sidebarRatingText = document.getElementById('sidebarRatingText');
    
    if (sidebarStars.length > 0 && sidebarRatingText) {
        const ratingTexts = {
            1: "Ужасно",
            2: "Плохо",
            3: "Нормально",
            4: "Хорошо",
            5: "Отлично"
        };
        
        sidebarStars.forEach(star => {
            star.addEventListener('change', function() {
                const rating = this.value;
                sidebarRatingText.textContent = ratingTexts[rating] + ` (${rating}/5)`;
                

                sidebarStars.forEach(s => {
                    const label = s.nextElementSibling;
                    if (label) {
                        label.style.color = '#ddd';
                    }
                });
                

                for (let i = 0; i < rating; i++) {
                    if (sidebarStars[i] && sidebarStars[i].nextElementSibling) {
                        sidebarStars[i].nextElementSibling.style.color = 'var(--primary-color)';
                    }
                }
            });
        });
    }


});
</script>
@endsection