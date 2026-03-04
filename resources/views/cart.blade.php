@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Корзина</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(isset($items) && count($items) > 0)
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($item['image_url'])
                                    <img src="{{ asset($item['image_url']) }}" alt="{{ $item['name'] }}" style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;">
                                @endif
                                <a href="{{ route('product.show', $item['id']) }}">{{ $item['name'] }}</a>
                            </div>
                        </td>
                        <td>{{ number_format($item['price'], 0, ',', ' ') }} ₽</td>
                        <td>
                            <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="id" value="{{ $item['id'] }}">
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['stock'] }}" class="form-control" style="width: 80px;">
                                <button type="submit" class="btn btn-sm btn-outline-primary ms-2">Обновить</button>
                            </form>
                        </td>
                        <td>{{ number_format($item['subtotal'], 0, ',', ' ') }} ₽</td>
                        <td>
                            <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить товар из корзины?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Итого:</th>
                        <th>{{ number_format($total, 0, ',', ' ') }} ₽</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            <a href="{{ route('checkout') }}" class="btn btn-success btn-lg">Оформить заказ</a>
        </div>
    @else
        <div class="alert alert-info text-center">
            Ваша корзина пуста. <a href="{{ route('catalog') }}">Перейти в каталог</a>
        </div>
    @endif
</div>
@endsection