@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Мой профиль</h5>
                </div>
                <div class="card-body">
                    <p><strong>Имя пользователя:</strong> {{ $user->name ?? $user->username }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Дата регистрации:</strong> {{ $user->created_at ? date('d.m.Y', strtotime($user->created_at)) : 'не указана' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Мои заказы</h5>
                </div>
                <div class="card-body">
                    @if($orders->isEmpty())
                        <p class="text-muted">У вас пока нет заказов.</p>
                    @else
                        @foreach($orders as $order)
                        <div class="card mb-3">
                            <div class="card-header">
                                <strong>Заказ №{{ $order->id }}</strong> от {{ date('d.m.Y H:i', strtotime($order->order_date)) }}
                                <span class="badge bg-{{ 
                                  $order->status == 'В обработке' ? 'warning' : 
                                  ($order->status == 'Готовится' ? 'info' : 
                                  ($order->status == 'Отправлен' ? 'primary' : 
                                  ($order->status == 'Доставлен' ? 'success' : 
                                  ($order->status == 'Отменён' ? 'danger' : 'secondary')))) 
}}">
                                  {{ $order->status }}
                                </span>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Товар</th>
                                            <th>Цена</th>
                                            <th>Количество</th>
                                            <th>Сумма</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                        <tr>
                                            <td>
                                                @if($item->image_url)
                                                    <img src="{{ asset($item->image_url) }}" alt="{{ $item->name }}" style="width: 30px; height: 30px; object-fit: cover; margin-right: 5px;">
                                                @endif
                                                <a href="{{ route('product.show', $item->product_id) }}">{{ $item->name }}</a>
                                            </td>
                                            <td>{{ number_format($item->price_at_time, 0, ',', ' ') }} ₽</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ number_format($item->price_at_time * $item->quantity, 0, ',', ' ') }} ₽</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end">Итого:</th>
                                            <th>{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection