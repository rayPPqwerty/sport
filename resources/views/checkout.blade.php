@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Оформление заказа</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Подтверждение заказа</h5>
                </div>
                <div class="card-body">
                    <p>Вы собираетесь оформить заказ на следующие товары:</p>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Цена</th>
                                <th>Количество</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td><a href="{{ route('product.show', $item['id']) }}">{{ $item['name'] }}</a></td>
                                <td>{{ number_format($item['price'], 0, ',', ' ') }} ₽</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>{{ number_format($item['subtotal'], 0, ',', ' ') }} ₽</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Итого:</th>
                                <th>{{ number_format($total, 0, ',', ' ') }} ₽</th>
                            </tr>
                        </tfoot>
                    </table>

                    <form action="{{ route('checkout.place') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success" onclick="confirm('Подтверждаете заказ?')">Подтвердить заказ</button>
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">Вернуться в корзину</a>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Данные покупателя</h5>
                </div>
                <div class="card-body">
                    <p><strong>Имя:</strong> {{ Auth::user()->name ?? '' }}</p>
                    <p><strong>Email:</strong> {{ Auth::user()->email ?? '' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection