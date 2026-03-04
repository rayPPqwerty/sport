@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Товары</h1>
        <a href="{{ route('admin.product.create') }}" class="btn btn-success">+ Добавить товар</a>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Изображение</th>
                <th>Название</th>
                <th>Цена</th>
                <th>Категория</th>
                <th>Бренд</th>
                <th>Остаток</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    @if($product->image_url)
                        <img src="{{ asset($product->image_url) }}" style="height: 50px; width: 50px; object-fit: cover;">
                    @else
                        <span class="text-muted">Нет фото</span>
                    @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ number_format($product->price, 0, ',', ' ') }} ₽</td>
                <td>{{ $product->category_name ?? '-' }}</td>
                <td>{{ $product->brand_name ?? '-' }}</td>
                <td>{{ $product->stock_quantity }}</td>
                <td>
                    <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-sm btn-primary">Ред</a>
                    <form action="{{ route('admin.product.delete', $product->id) }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить товар?')">Уд</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection