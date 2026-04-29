@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="dashboard-header mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-6 fw-bold mb-2">ПАНЕЛЬ ПРОДАВЦА</h1>
                <p class="text-muted">Управляйте своими товарами и отслеживайте заказы</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="user-avatar">
                    <div class="avatar-circle bg-primary text-white">
                        {{ strtoupper(mb_substr(Auth::user()->name, 0, 1, 'UTF-8')) }}
                    </div>
                    <div class="mt-2">
                        <span class="badge bg-primary">{{ Auth::user()->name }}</span>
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

    <!-- Вкладки -->
    <ul class="nav nav-tabs mb-4" id="sellerTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">
                <i class="bi bi-box-seam me-2"></i>Мои товары
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">
                <i class="bi bi-truck me-2"></i>Заказы
                @if(isset($orders) && $orders->count() > 0)
                    <span class="badge bg-danger ms-1">{{ $orders->count() }}</span>
                @endif
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Вкладка ТОВАРЫ -->
        <div class="tab-pane fade show active" id="products" role="tabpanel">
            <div class="row">
                <div class="col-12">
                    
                    <!-- Кнопка добавления товара -->
                    <div class="mb-4">
                        <button class="btn btn-primary btn-lg" type="button" data-bs-toggle="collapse" data-bs-target="#addProductForm">
                            <i class="bi bi-plus-circle me-2"></i>Добавить новый товар
                        </button>
                    </div>

                    <!-- Форма добавления товара -->
                    <div class="collapse mb-4" id="addProductForm">
                        <div class="admin-card">
                            <div class="admin-card-header bg-light">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-plus-circle fs-3 text-primary me-3"></i>
                                    <div>
                                        <h5 class="mb-0">НОВЫЙ ТОВАР</h5>
                                        <p class="text-muted mb-0 small">Заполните форму для добавления товара</p>
                                    </div>
                                </div>
                            </div>

                            <div class="admin-card-body">
                                <form action="{{ route('seller.addProduct') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label for="name" class="form-label">Название товара <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="name" name="name" required>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="model" class="form-label">Модель <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="model" name="model" required>
                                        </div>
                                        
                                        <div class="col-12">
                                            <label for="description" class="form-label">Описание <span class="text-danger">*</span></label>
                                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="price" class="form-label">Цена (₽) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="price" name="price" min="0" step="100" required>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="image" class="form-label">Изображение <span class="text-danger">*</span></label>
                                            <input class="form-control" type="file" id="image" name="image" accept="image/*" required>
                                            <small class="text-muted">JPG, PNG, GIF, WEBP (макс. 2MB)</small>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="category_id" class="form-label">Категория <span class="text-danger">*</span></label>
                                            <select class="form-select" id="category_id" name="category_id" required>
                                                <option value="">Выберите категорию</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label for="year" class="form-label">Год выпуска <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="year" name="year" min="2000" max="{{ date('Y') + 1 }}" required>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label for="country" class="form-label">Страна <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="country" name="country" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="in_stock" class="form-label">Количество на складе <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="in_stock" name="in_stock" min="0" required>
                                        </div>

                                        <div class="col-12 mt-4">
                                            <button type="submit" class="btn btn-primary px-4">
                                                <i class="bi bi-check-circle me-2"></i>ДОБАВИТЬ ТОВАР
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary px-4" data-bs-toggle="collapse" data-bs-target="#addProductForm">
                                                <i class="bi bi-x-circle me-2"></i>ОТМЕНА
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Список товаров продавца -->
                    <div class="orders-table">
                        <h4 class="mb-4">Мои товары</h4>
                        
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
                                        <td>{{ $product->category_name ?? $product->category }}</td>
                                        <td><strong class="text-primary">{{ number_format($product->price, 0, '', ' ') }} ₽</strong></td>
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
                                                <form method="POST" action="{{ route('seller.deleteProduct') }}" style="display: inline;" onsubmit="return confirm('Вы уверены, что хотите удалить товар «{{ $product->name }}»?');">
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
                                    <td>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-box-seam fs-1 d-block text-muted mb-3"></i>
                                            <p class="text-muted mb-0">У вас пока нет товаров</p>
                                            <button class="btn btn-primary btn-sm mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#addProductForm">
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
        </div>

        <!-- Вкладка ЗАКАЗЫ -->
        <div class="tab-pane fade" id="orders" role="tabpanel">
            <div class="orders-section">
                <h4 class="mb-4">Заказы на мои товары</h4>
                
                @if(isset($orders) && $orders->count() > 0)
                    @foreach($orders as $order)
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Заказ #{{ $order->id }}</strong>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">От: {{ $order->created_at }}</small>
                                </div>
                                <div class="col-md-4">
                                    <form method="POST" action="{{ route('seller.updateOrderStatus') }}" class="d-flex gap-2">
                                        @csrf
                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                        <select name="status" class="form-select form-select-sm" style="width: auto;">
                                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Ожидает оплаты</option>
                                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>🔄 В обработке</option>
                                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>✅ Выполнен</option>
                                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ Отменен</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="bi bi-check-lg"></i> Обновить
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-2 text-end">
                                    <strong class="text-primary">{{ number_format($order->total_amount, 0, '', ' ') }} ₽</strong>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <small class="text-muted">Покупатель:</small>
                                    <p class="mb-0"><strong>{{ $order->user_name }}</strong></p>
                                    <small>{{ $order->user_email }}</small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Телефон:</small>
                                    <p><strong>{{ $order->user_phone ?? 'Не указан' }}</strong></p>
                                </div>
                            </div>
                            
                            <!-- Статус заказа с цветом -->
                            <div class="mb-3">
                                @php
                                    $statusClass = '';
                                    $statusText = '';
                                    switch($order->status) {
                                        case 'pending':
                                            $statusClass = 'warning';
                                            $statusText = '⏳ Ожидает оплаты';
                                            break;
                                        case 'processing':
                                            $statusClass = 'info';
                                            $statusText = '🔄 В обработке';
                                            break;
                                        case 'completed':
                                            $statusClass = 'success';
                                            $statusText = '✅ Выполнен';
                                            break;
                                        case 'cancelled':
                                            $statusClass = 'danger';
                                            $statusText = '❌ Отменен';
                                            break;
                                        default:
                                            $statusClass = 'secondary';
                                            $statusText = $order->status;
                                    }
                                @endphp
                                <span class="badge bg-{{ $statusClass }} fs-6">{{ $statusText }}</span>
                            </div>
                            
                            <hr>
                            
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Товар</th>
                                            <th>Модель</th>
                                            <th>Кол-во</th>
                                            <th>Цена</th>
                                            <th>Сумма</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($item->image)
                                                    <img src="{{ asset($item->image) }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px;">
                                                    @endif
                                                    {{ $item->name }}
                                                </div>
                                            </td>
                                            <td>{{ $item->model }}</td>
                                            <td>{{ $item->quantity }} шт</td>
                                            <td>{{ number_format($item->unit_price, 0, '', ' ') }} ₽</td>
                                            <td>{{ number_format($item->quantity * $item->unit_price, 0, '', ' ') }} ₽</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="4" class="text-end fw-bold">Итого:</td>
                                            <td class="fw-bold text-primary">{{ number_format($order->total_amount, 0, '', ' ') }} ₽</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted mb-3 d-block"></i>
                        <h5 class="text-muted">Нет заказов</h5>
                        <p class="text-muted">Заказов на ваши товары пока нет</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно редактирования товара -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Редактировать товар</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('seller.updateProduct') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="product_id" id="edit_product_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Название товара</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Модель</label>
                            <input type="text" class="form-control" id="edit_model" name="model" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Описание</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="2" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Цена (₽)</label>
                            <input type="number" class="form-control" id="edit_price" name="price" min="0" step="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Категория</label>
                            <select class="form-select" id="edit_category_id" name="category_id" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Год выпуска</label>
                            <input type="number" class="form-control" id="edit_year" name="year">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Страна</label>
                            <input type="text" class="form-control" id="edit_country" name="country">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Количество</label>
                            <input type="number" class="form-control" id="edit_in_stock" name="in_stock" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Новое изображение</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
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

<script>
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