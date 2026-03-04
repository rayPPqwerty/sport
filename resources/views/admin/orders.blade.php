@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-3">Заказы</h1>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Дата</th>
                <th>Покупатель</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ date('d.m.Y H:i', strtotime($order->order_date)) }}</td>
                <td>{{ $order->login }}</td>
                <td>{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</td>
                <td>
                <span class="badge bg-{{ 
                 $order->status == 'В обработке' ? 'warning' : 
                 ($order->status == 'Готовится' ? 'info' : 
                 ($order->status == 'Отправлен' ? 'primary' : 
                 ($order->status == 'Доставлен' ? 'success' : 
                 ($order->status == 'Отменён' ? 'danger' : 'secondary')))) 
}}">
    {{ $order->status }}
</span>
                </td>
                <td>
                    <a href="{{ route('admin.order.show', $order->id) }}" class="btn btn-sm btn-info">Просмотр</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection