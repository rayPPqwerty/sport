@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('admin.orders') }}" class="btn btn-secondary mb-3">← Назад к заказам</a>
    
    <h1>Заказ №{{ $order->id }}</h1>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">Информация о заказе</div>
                <div class="card-body">
                    <p><strong>Дата:</strong> {{ date('d.m.Y H:i', strtotime($order->order_date)) }}</p>
                    <p><strong>Покупатель:</strong> {{ $order->surname }} {{ $order->name }} {{ $order->patronymic }}</p>
                    <p><strong>Логин:</strong> {{ $order->login }}</p>
                    <p><strong>Email:</strong> {{ $order->email }}</p>
                    <p><strong>Статус:</strong>
                        <form action="{{ route('admin.order.status', $order->id) }}" method="POST" class="d-inline">
                            @csrf
                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm d-inline w-auto">
                            <option value="В обработке" {{ $order->status == 'В обработке' ? 'selected' : '' }}>В обработке</option>
                            <option value="Готовится" {{ $order->status == 'Готовится' ? 'selected' : '' }}>Готовится</option>
                            <option value="Отправлен" {{ $order->status == 'Отправлен' ? 'selected' : '' }}>Отправлен</option>
                            <option value="Доставлен" {{ $order->status == 'Доставлен' ? 'selected' : '' }}>Доставлен</option>
                            <option value="Отменён" {{ $order->status == 'Отменён' ? 'selected' : '' }}>Отменён</option>
                        </select>
                        </form>
                    </p>
                    <p><strong>Итого:</strong> {{ number_format($order->total_amount, 0, ',', ' ') }} ₽</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Товары в заказе</div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Цена</th>
                                <th>Кол-во</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>
                                    @if($item->image_url)
                                        <img src="{{ asset($item->image_url) }}" style="height: 30px; margin-right: 5px;">
                                    @endif
                                    {{ $item->name }}
                                </td>
                                <td>{{ number_format($item->price_at_time, 0, ',', ' ') }} ₽</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price_at_time * $item->quantity, 0, ',', ' ') }} ₽</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection