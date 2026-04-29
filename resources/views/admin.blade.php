@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="dashboard-header mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-6 fw-bold mb-2">ДОБРО ПОЖАЛОВАТЬ В ПАНЕЛЬ АДМИНИСТРАТОРА, {{ Auth::user()->name }}!</h1>
                <p class="text-muted">Панель управления сайтом: статистика, модерация, настройки</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="user-avatar">
                    <div class="avatar-circle">
                        {{ strtoupper(mb_substr(Auth::user()->name, 0, 1, 'UTF-8')) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @if(session('msg'))
    <div class="alert alert-{{ session('msg_type', 'success') }} alert-dismissible fade show mt-3" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('msg') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif


<div class="row mb-4 align-items-center">
    <div class="col-12">
        <div class="dashboard-sidebar">
            <div class="sidebar-header">
                <h5>МЕНЮ</h5>
            </div>
            <div class="sidebar-menu d-flex flex-wrap justify-content-center">
                <a href="#" class="sidebar-item active" data-target="site-reviews">
                    <i class="bi bi-emoji-smile me-3"></i>Отзывы о сайте
                </a>
                
                <a href="#" class="sidebar-item" data-target="users-block">
                    <i class="bi bi-people-fill me-3"></i>Управление пользователями
                </a>
                
                <a href="#" class="sidebar-item" data-target="product-reviews">
                    <i class="bi bi-chat-square-text me-3"></i>Отзывы о товарах
                </a>
                
                <a href="#" class="sidebar-item" data-target="products-block">
                    <i class="bi bi-box-seam me-3"></i>Управление товарами
                </a>
                
                <a href="#" class="sidebar-item" data-target="categories-block">
                    <i class="bi bi-folder me-3"></i>Управление категориями
                </a>
                
                <a href="#" class="sidebar-item" data-target="orders-block">
                    <i class="bi bi-truck me-3"></i>Управление заказами
                </a>
            </div>
        </div>
    </div>
</div>


    <div class="row">
        <div class="col-12">
            <div class="dashboard-content">

                <div id="site-reviews" class="content-block">
                    <div class="orders-table">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Имя пользователя</th>
                                        <th>ДАТА</th>
                                        <th>Почта</th>
                                        <th>Комментарий</th>
                                        <th>ДЕЙСТВИЯ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reviews as $review)
                                    <tr>
                                        <td><strong>{{ $review->name }}</strong></td>
                                        <td><small class="text-muted">{{ $review->created_at}}</small></td>
                                        <td>{{ $review->email }}</td>
                                        <td>{{ $review->message }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('removeReview') }}">
                                                @csrf
                                                <input type="hidden" name="review_id" value="{{ $review->id }}">
                                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Вы точно уверены что хотите удалить этот отзыв?')">
                                                    <i class="bi bi-trash me-2"></i>Удалить этот отзыв
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


                <div id="users-block" class="content-block" style="display: none;">
    <div class="users-section">
        <h4 class="mb-4">Управление пользователями</h4>
        
        <form id="users-batch-form" method="POST" action="{{ route('updateUsersBatch') }}">
            @csrf
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Телефон</th>
                            <th>Роль</th>
                            <th>Статус бана</th>
                            <th>Дата регистрации</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users_info as $user_info)
                        <tr>
                            <td><span class="badge bg-secondary">#{{ $user_info->id }}</span></td>
                            <td>
                                <strong>{{ $user_info->name }}</strong>
                                @if($user_info->ban == 1)
                                    <span class="badge bg-danger ms-1">ЗАБАНЕН</span>
                                @endif
                            </td>
                            <td>{{ $user_info->email }}</td>
                            <td>{{ $user_info->phone }}</td>
                            <td>
                                <select name="admin[{{ $user_info->id }}]" class="form-select form-select-sm" style="width: 160px;">
                                    <option value="0" {{ $user_info->admin == 0 ? 'selected' : '' }}>Пользователь</option>
                                    <option value="1" {{ $user_info->admin == 1 ? 'selected' : '' }}>Администратор</option>
                                </select>
                            </td>
                            <td>
                                <select name="ban[{{ $user_info->id }}]" class="form-select form-select-sm" style="width: 140px;">
                                    <option value="0" {{ $user_info->ban == 0 ? 'selected' : '' }}>✅ Не забанен</option>
                                    <option value="1" {{ $user_info->ban == 1 ? 'selected' : '' }}>🔒 Забанен</option>
                                </select>
                            </td>
                            <td>{{ date('d.m.Y', strtotime($user_info->created_at)) }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    @if($user_info->ban == 0)
                                    <form method="POST" action="{{ route('banUser') }}" style="display: inline;" onsubmit="return confirm('Вы уверены, что хотите забанить пользователя {{ $user_info->name }}?');">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $user_info->id }}">
                                        <input type="hidden" name="ban" value="1">
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Забанить">
                                            <i class="bi bi-shield-slash"></i>
                                        </button>
                                    </form>
                                    @else
                                    <form method="POST" action="{{ route('banUser') }}" style="display: inline;" onsubmit="return confirm('Вы уверены, что хотите разбанить пользователя {{ $user_info->name }}?');">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $user_info->id }}">
                                        <input type="hidden" name="ban" value="0">
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Разбанить">
                                            <i class="bi bi-shield-check"></i>
                                        </button>
                                    </form>
                                    @endif
                                    <form method="POST" action="{{ route('deleteUser') }}" style="display: inline;" onsubmit="return confirm('Вы уверены, что хотите удалить пользователя {{ $user_info->name }}?');">
                                        @csrf
                                        <input type="hidden" name="users_id" value="{{ $user_info->id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Удалить">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                             </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>
    </div>
    <div class="mb-3 text-end">
        <button type="button" class="btn btn-primary btn-lg px-4 py-3 mt-3" onclick="document.getElementById('users-batch-form').submit()">
            <i class="bi bi-check-all me-2"></i>Сохранить все изменения
        </button>
    </div>
</div>

                <div id="product-reviews" class="content-block" style="display: none;">
                    <div class="orders-table">
                        <h4 class="mb-4">Отзывы о товарах</h4>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Товар</th>
                                        <th>Пользователь</th>
                                        <th>Рейтинг</th>
                                        <th>Отзыв</th>
                                        <th>Дата</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reviews_prod as $review)
                                    <tr>
                                        <td><span class="badge bg-secondary">#{{ $review->id }}</span></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($review->product_image)
                                                <div style="width: 40px; height: 40px; background-color: #e9ecef; border-radius: 4px; margin-right: 10px; overflow: hidden;">
                                                    <img src="{{ asset($review->product_image) }}" alt="{{ $review->product_name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                @else
                                                <div style="width: 40px; height: 40px; background-color: #e9ecef; border-radius: 4px; margin-right: 10px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-image text-secondary"></i>
                                                </div>
                                                @endif
                                                <span>{{ $review->product_name }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $review->user_name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $review->user_email }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-warning">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $review->rating)
                                                        <i class="bi bi-star-fill"></i>
                                                    @else
                                                        <i class="bi bi-star"></i>
                                                    @endif
                                                @endfor
                                            </span>
                                            <span class="ms-1">{{ $review->rating }}.0</span>
                                        </td>
                                        <td>
                                            <span class="review-text" style="max-width: 250px; display: block;">
                                                {{ $review->review_text }}
                                            </span>
                                        </td>
                                        <td>{{ $review->created_at }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('deleteProductReview') }}" style="display: inline;">
                                                @csrf
                                                <input type="hidden" name="review_id" value="{{ $review->id }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить этот отзыв?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


                <div id="products-block" class="content-block" style="display: none;">
                    <div class="products-section">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0">Управление товарами</h4>
                            <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#addProductForm" aria-expanded="false">
                                <i class="bi bi-plus-circle me-2"></i>Добавить новый товар
                            </button>
                        </div>


<div class="collapse mb-4" id="addProductForm">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="admin-card">

                <div class="admin-card-header">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-plus-circle fs-3 text-primary me-3"></i>
                        <div>
                            <h1 class="h3 mb-0">ДОБАВИТЬ ТОВАР</h1>
                            <p class="text-muted mb-0">Заполните форму для добавления нового спортивного товара</p>
                        </div>
                    </div>
                </div>


                <div class="admin-card-body">
                    <form action="{{ route('img') }}" method="post" enctype="multipart/form-data" id="addProductFormSubmit">
                        @csrf
                        
                        <div class="row g-4">

                            <div class="col-12">
                                <div class="form-section-header">
                                    <h5>ОСНОВНАЯ ИНФОРМАЦИЯ</h5>
                                    <hr>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="name" class="form-label">
                                    Название товара <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="name" 
                                       name="name" 
                                       placeholder="Например: Кроссовки для бега Nike"
                                       required>
                                <div class="invalid-feedback">Введите название товара</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="model" class="form-label">
                                    Модель <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="model" 
                                       name="model" 
                                       placeholder="Например: Air Zoom Pegasus 39"
                                       required>
                                <div class="invalid-feedback">Введите модель товара</div>
                            </div>
                            
                            <div class="col-12">
                                <label for="description" class="form-label">
                                    Описание <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" 
                                          id="description" 
                                          name="description" 
                                          rows="3"
                                          placeholder="Опишите товар..."
                                          required></textarea>
                                <div class="invalid-feedback">Введите описание товара</div>
                            </div>


                            <div class="col-md-6">
                                <label for="price" class="form-label">
                                    Цена (₽) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" 
                                           class="form-control" 
                                           id="price" 
                                           name="price" 
                                           placeholder="0"
                                           min="0" 
                                           step="100" 
                                           required>
                                    <span class="input-group-text">₽</span>
                                </div>
                                <div class="invalid-feedback">Введите корректную цену</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="image" class="form-label">
                                    Изображение <span class="text-danger">*</span>
                                </label>
                                <input class="form-control" 
                                       type="file" 
                                       id="image" 
                                       name="image" 
                                       accept="image/*" 
                                       required>
                                <small class="text-muted">JPG, PNG, GIF, WEBP (макс. 5MB)</small>
                                <div class="invalid-feedback">Выберите изображение товара</div>
                            </div>


                            <div class="col-12 mt-4">
                                <div class="form-section-header">
                                    <h5>ХАРАКТЕРИСТИКИ</h5>
                                    <hr>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="category_id" class="form-label">
                                    Категория <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="" selected disabled>Выберите категорию</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Выберите категорию</div>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="year" class="form-label">
                                    Год выпуска <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       class="form-control" 
                                       id="year" 
                                       name="year" 
                                       placeholder="2023"
                                       min="2000" 
                                       max="{{ date('Y') + 1 }}" 
                                       required>
                                <div class="invalid-feedback">Введите корректный год</div>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="country" class="form-label">
                                    Страна <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="country" 
                                       name="country" 
                                       placeholder="Например: США"
                                       required>
                                <div class="invalid-feedback">Введите страну-производителя</div>
                            </div>

                            <div class="col-md-6">
                                <label for="in_stock" class="form-label">
                                    Количество на складе <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       class="form-control" 
                                       id="in_stock" 
                                       name="in_stock" 
                                       placeholder="0"
                                       min="0" 
                                       required>
                                <div class="invalid-feedback">Введите количество</div>
                            </div>


                            <div class="col-12 mt-5">
                                <div class="d-flex flex-wrap gap-3">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-check-circle me-2"></i>ДОБАВИТЬ ТОВАР
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-toggle="collapse" data-bs-target="#addProductForm">
                                        <i class="bi bi-x-circle me-2"></i>ОТМЕНА
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>


                <div class="admin-card-footer bg-light p-3 rounded-bottom">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Поля, отмеченные <span class="text-danger">*</span>, обязательны для заполнения
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

                        <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editProductModalLabel">Редактировать товар</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('updateProduct') }}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="product_id" id="edit_product_id">
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="edit_name" class="form-label">Название товара <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="edit_name" name="name" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="edit_model" class="form-label">Модель <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="edit_model" name="model" required>
                                                </div>
                                                <div class="col-12">
                                                    <label for="edit_description" class="form-label">Описание <span class="text-danger">*</span></label>
                                                    <textarea class="form-control" id="edit_description" name="description" rows="2" required></textarea>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="edit_price" class="form-label">Цена (₽) <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control" id="edit_price" name="price" min="0" step="100" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="edit_category_id" class="form-label">Категория <span class="text-danger">*</span></label>
                                                    <select class="form-select" id="edit_category_id" name="category_id" required>
                                                        <option value="">Выберите категорию</option>
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="edit_year" class="form-label">Год выпуска</label>
                                                    <input type="number" class="form-control" id="edit_year" name="year" min="2000" max="{{ date('Y') + 1 }}">
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="edit_country" class="form-label">Страна</label>
                                                    <input type="text" class="form-control" id="edit_country" name="country">
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="edit_in_stock" class="form-label">Количество</label>
                                                    <input type="number" class="form-control" id="edit_in_stock" name="in_stock" min="0">
                                                </div>

                                                <div class="col-12">
                                                    <label for="edit_image" class="form-label">Новое изображение</label>
                                                    <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
                                                    <small class="text-muted">Оставьте пустым, если не хотите менять изображение</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                        <div class="orders-table">
                            <h5 class="mb-3">Список товаров</h5>

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Изображение</th>
                                            <th>Название</th>
                                            <th>Модель</th>
                                            <th>Категория</th>
                                            <th>Цена</th>
                                            <th>В наличии</th>
                                            <th>Действия</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($products as $product)
                                        <tr>
                                            <td><span class="badge bg-secondary">#{{ $product->id }}</span></td>
                                            <td>
                                                @if($product->image && $product->image != '/public/img/default-product.jpg')
                                                <div style="width: 50px; height: 50px; border-radius: 4px; overflow: hidden;">
                                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                @else
                                                <div style="width: 50px; height: 50px; background-color: #e9ecef; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-image text-secondary fs-4"></i>
                                                </div>
                                                @endif
                                            </td>
                                            <td><strong>{{ $product->name }}</strong></td>
                                            <td>{{ $product->model }}</td>
                                            <td>
                                                @php
                                                    $categoryName = DB::table('categories')->where('id', $product->category_id)->value('name');
                                                @endphp
                                                {{ $categoryName ?? $product->category ?? 'Без категории' }}
                                            </td>
                                            <td><strong>{{ number_format($product->price, 0, '', ' ') }} ₽</strong></td>
                                            <td>
                                                @if($product->in_stock > 10)
                                                    <span class="badge bg-success">{{ $product->in_stock }} шт</span>
                                                @elseif($product->in_stock > 0)
                                                    <span class="badge bg-warning text-dark">{{ $product->in_stock }} шт</span>
                                                @else
                                                    <span class="badge bg-danger">Нет в наличии</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" title="Редактировать"
                                                            onclick="editProduct(
                                                                '{{ $product->id }}',
                                                                '{{ addslashes($product->name) }}',
                                                                '{{ addslashes($product->model) }}',
                                                                '{{ addslashes($product->description) }}',
                                                                '{{ $product->price }}',
                                                                '{{ $product->category_id }}',
                                                                '{{ $product->year }}',
                                                                '{{ addslashes($product->country) }}',
                                                                '{{ $product->in_stock }}'
                                                            )">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <form method="POST" action="{{ route('deleteProduct') }}" style="display: inline;" onsubmit="return confirm('Вы уверены, что хотите удалить товар «{{ $product->name }}»? Это действие нельзя отменить.');">
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Удалить">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <i class="bi bi-box fs-1 d-block text-muted mb-2"></i>
                                                <p class="text-muted mb-0">Товары не найдены</p>
                                                <button class="btn btn-sm btn-primary mt-2" type="button" data-bs-toggle="collapse" data-bs-target="#addProductForm">
                                                    <i class="bi bi-plus-circle me-1"></i>Добавить первый товар
                                                </button>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="categories-block" class="content-block" style="display: none;">
                    <div class="categories-section">
 
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0">Управление категориями</h4>
                            <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#addCategoryForm" aria-expanded="false">
                                <i class="bi bi-plus-circle me-2"></i>Добавить категорию
                            </button>
                        </div>


<div class="collapse mb-4" id="addCategoryForm">
    <div class="admin-card">
        <div class="admin-card-header bg-light">
            <div class="d-flex align-items-center">
                <i class="bi bi-folder-plus fs-3 text-primary me-3"></i>
                <div>
                    <h5 class="mb-0">НОВАЯ КАТЕГОРИЯ</h5>
                    <p class="text-muted mb-0 small">Заполните форму для добавления новой категории</p>
                </div>
            </div>
        </div>

        <div class="admin-card-body">
            <form action="{{ route('addCategory') }}" method="post" id="addCategoryFormSubmit">
                @csrf
                
                <div class="row g-4">
                    <div class="col-md-8">
                        <label for="category_name" class="form-label fw-medium">
                            Название категории <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="category_name" 
                               name="category_name" 
                               placeholder="Например: Кроссовки, Футболки, Мячи"
                               required>
                        <div class="invalid-feedback">
                            Пожалуйста, заполните название категории
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <label for="category_description" class="form-label fw-medium">
                            Описание категории
                        </label>
                        <textarea class="form-control" 
                                  id="category_description" 
                                  name="category_description" 
                                  rows="2"
                                  placeholder="Краткое описание категории..."></textarea>
                    </div>


                    <div class="col-12 mt-4">
                        <div class="d-flex flex-wrap gap-3">
                            <button type="submit" class="btn btn-primary px-4" id="submitCategoryBtn">
                                <i class="bi bi-check-circle me-2"></i>ДОБАВИТЬ КАТЕГОРИЮ
                            </button>
                            <button type="button" class="btn btn-outline-secondary px-4" data-bs-toggle="collapse" data-bs-target="#addCategoryForm">
                                <i class="bi bi-x-circle me-2"></i>ОТМЕНА
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>




<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Редактировать категорию</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('updateCategory') }}" method="post">
                @csrf
                <input type="hidden" name="category_id" id="edit_category_id" value="">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_category_name" class="form-label">Название категории <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_category_name" name="category_name" value="" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_category_description" class="form-label">Описание категории</label>
                        <textarea class="form-control" id="edit_category_description" name="category_description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                </div>
            </form>
        </div>
    </div>
</div>

                        <div class="orders-table">
                            <h5 class="mb-3">Список категорий</h5>
                            
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Название</th>
                                            <th>Описание</th>
                                            <th>Дата создания</th>
                                            <th>Действия</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                             @foreach ($categories as $category)
<tr>
    <td><span class="badge bg-secondary">{{ $category->id }}</span></td>
    <td><strong>{{ $category->name }}</strong></td>
    <td>{{ $category->description ?? '—' }}</td>
    <td><span class="badge bg-info">{{ $category->created_at }}</span></td>
    <td>
        <button class="btn btn-sm btn-outline-primary" 
        onclick="editCategory(
            {{ $category->id }},
            '{{ addslashes($category->name) }}',
            '{{ addslashes($category->description ?? '') }}'
        )">
    <i class="bi bi-pencil"></i>
</button>

        <form method="POST" action="{{ route('deleteCategory') }}" style="display: inline;">
            @csrf
            <input type="hidden" name="category_id" value="{{ $category->id }}">
            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить эту категорию?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </td>
</tr>
@endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


                <div id="orders-block" class="content-block" style="display: none;">
                    <div class="orders-section">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0">Управление заказами</h4>
                            <div class="btn-group">
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Все заказы</a></li>
                                    <li><a class="dropdown-item" href="#">Новые</a></li>
                                    <li><a class="dropdown-item" href="#">В обработке</a></li>
                                    <li><a class="dropdown-item" href="#">Доставленные</a></li>
                                    <li><a class="dropdown-item" href="#">Отмененные</a></li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="bg-light p-3 rounded text-center">
                                    <span class="text-muted small">Всего заказов</span>
                                    <h3 class="mb-0">{{ $orders->count() }}</h3>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="bg-light p-3 rounded text-center">
                                    <span class="text-muted small">На сумму</span>
                                    <h3 class="mb-0">{{ number_format($orders->sum('total_amount'), 0, '', ' ') }} ₽</h3>
                                </div>
                            </div>
                        </div>

    
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>№ заказа</th>
                                    <th>Покупатель</th>
                                    <th>Товары</th>
                                    <th>Сумма</th>
                                    <th>Дата</th>
                                    <th>Статус</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td><span class="badge bg-secondary">{{ $order->id }}</span></td>
                                    <td>
                                        <strong>{{ $order->user_name }}</strong><br>
                                        <small>{{ $order->user_email }}</small>
                                    </td>
                                    <td>
                                        @foreach($order->products as $product)
                                            <div>{{ $product->product_name }} ({{ $product->quantity }} шт)</div>
                                        @endforeach
                                    </td>
                                    <td>{{ number_format($order->total_amount, 0, '', ' ') }} ₽</td>
                                    <td>{{ $order->created_at }}</td>
                                    <td>
                                        <select name="status[{{ $order->id }}]" class="form-select form-select-sm" style="width: 170px;" form="status-batch-form">
                                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Ожидает оплаты</option>
<option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Оплата получена</option>
<option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Выполнен</option>
<option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Отменен</option>
<option value="refunded" {{ $order->status == 'refunded' ? 'selected' : '' }}>Возврат средств</option>
                                        </select>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('deleteOrder') }}" class="d-inline" onsubmit="return confirm('Удалить заказ?')">
                                            @csrf
                                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mb-3 text-end">
                            <button type="button" class="btn btn-primary btn-lg px-4 py-3" onclick="document.getElementById('status-batch-form').submit()">
                                <i class="bi bi-check-all me-2"></i>Сохранить все изменения
                            </button>
                        </div>

                        <form id="status-batch-form" method="POST" action="{{ route('updateOrderStatusBatch') }}" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>

<script>
 
document.addEventListener('DOMContentLoaded', function() {
    const menuItems = document.querySelectorAll('.sidebar-item[data-target]');
    const blocks = document.querySelectorAll('.content-block');
    
    menuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            menuItems.forEach(i => i.classList.remove('active'));
            this.classList.add('active');
            
            const targetId = this.dataset.target;
            
            blocks.forEach(block => {
                block.style.display = 'none';
            });
            
            document.getElementById(targetId).style.display = 'block';
        });
    });
});

function editCategory(id, name, description) {
    // Заполняем поля текущими значениями из БД (старые значения)
    document.querySelector('input[name="category_id"]').value = id;
    document.querySelector('input[name="category_name"]').value = name;
    document.querySelector('textarea[name="category_description"]').value = description || '';
    
    // Показываем модальное окно
    var modal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
    modal.show();
}

function editProduct(id, name, model, description, price, category_id, year, country, in_stock) {
    document.getElementById('edit_product_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_model').value = model;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_category_id').value = category_id;
    document.getElementById('edit_year').value = year || '';
    document.getElementById('edit_country').value = country || '';
    document.getElementById('edit_in_stock').value = in_stock || 0;
    
    var modal = new bootstrap.Modal(document.getElementById('editProductModal'));
    modal.show();
}


</script>
@endsection