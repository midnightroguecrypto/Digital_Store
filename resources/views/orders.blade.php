@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="page-header mb-5">
        <h1 class="section-title mb-3">ВСЕ ЗАКАЗЫ</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Главная</a></li>
                <li class="breadcrumb-item active">Заказы</li>
            </ol>
        </nav>
    </div>

    @if($orders->isEmpty())

        <div class="empty-orders text-center py-5">
            <div class="empty-icon mb-4">
                <i class="bi bi-box display-1 text-muted"></i>
            </div>
            <h3 class="mb-3">ЗАКАЗЫ ОТСУТСТВУЮТ</h3>
            <p class="text-muted mb-4">У вас пока нет оформленных заказов</p>
            <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-cart me-2"></i>ПЕРЕЙТИ К ПОКУПКАМ
            </a>
        </div>
    @else
                                                                        @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif  

        <div class="orders-table">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>№ ЗАКАЗА</th>
                            <th>ДАТА</th>
                            <th>СТАТУС</th>
                            <th>ТОВАРЫ</th>
                            <th>СУММА</th>
                            <th>ДЕЙСТВИЯ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>
                                <strong>#{{ $order->id }}</strong>
                            </td>
                            <td>
                                <small class="text-muted">{{ $order->created_at}}</small>
                            </td>
<td>
@switch($order->status)
    @case('pending')
    @case('active')
        <span class="badge bg-warning">В ОБРАБОТКЕ</span>
        @break
    @case('processing')
        <span class="badge bg-info">ОПЛАТА ПОЛУЧЕНА</span>
        @break
    @case('completed')
        <span class="badge bg-success">ВЫПОЛНЕН</span>
        @break
    @case('cancelled')
        <span class="badge bg-danger">ОТМЕНЕН</span>
        @break
    @case('refunded')
        <span class="badge bg-secondary">ВОЗВРАТ СРЕДСТВ</span>
        @break
    @default
        <span class="badge bg-secondary">{{ strtoupper($order->status) }}</span>
@endswitch
</td>
                            <td>
                                <div class="order-products">
                                    @if($order->products->isNotEmpty())
                                        @foreach($order->products as $product)
                                        <div class="product-item">
                                            <div class="product-name">{{ $product->product_name }}</div>
                                            <div class="product-quantity">
                                                {{ $product->quantity }} шт. × {{ number_format($product->unit_price, 0, '', ' ') }} ₽
                                            </div>
                                        </div>
                                        @endforeach
                                    @else
                                        <span class="text-muted">Товары не найдены</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="order-total">
                                    <strong>{{ number_format($order->total_amount, 0, '', ' ') }} ₽</strong>
                                </div>
                            </td>
                            <td>
                                <div class="order-actions">     
                             
                           <form method="POST" action="{{ route('removeOrders') }}">
    @csrf
     <input type="hidden" name="order_id" value="{{ $order->id }}">
    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Вы точно уверены что хотите отменить заказ?')">
        <i class="bi bi-x-circle me-2"></i>Отменить заказ
    </button>
</form>

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


            <div class="orders-summary mt-5">
                <div class="row">
                    <div class="col-md-4">
                        <div class="summary-card">
                            <h5 class="mb-3">СТАТИСТИКА</h5>
                            <div class="summary-item">
                                <span>Всего заказов:</span>
                                <strong>{{ $orders->count() }}</strong>
                            </div>
                            @php
                                $totalAmount = $orders->sum('total_amount');
                                $activeOrders = $orders->where('status', 'active')->count();
                            @endphp
                            <div class="summary-item">
                                <span>Общая сумма:</span>
                                <strong>{{ number_format($totalAmount, 0, '', ' ') }} ₽</strong>
                            </div>

                        </div>
                    </div>
                    
<div class="col-md-8">
    <div class="summary-card">
        <h5 class="mb-3">ИНФОРМАЦИЯ О СТАТУСАХ</h5>
        <div class="alert alert-info mb-0">
 <i class="bi bi-info-circle me-2"></i>
<small>
    • Статус <span class="badge bg-warning">В ОБРАБОТКЕ</span> — заказ создан и ожидает обработки<br>
    • Статус <span class="badge bg-info">ОПЛАТА ПОЛУЧЕНА</span> — оплата поступила, ссылка на скачивание отправлена на email<br>
    • Статус <span class="badge bg-success">ВЫПОЛНЕН</span> — товар доступен для скачивания<br>
    • Статус <span class="badge bg-danger">ОТМЕНЕН</span> — заказ отменен<br>
    • Статус <span class="badge bg-secondary">ВОЗВРАТ СРЕДСТВ</span> — оформлен возврат денежных средств
</small>
        </div>
    </div>
</div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection