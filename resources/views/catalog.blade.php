@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Каталог товаров</h1>
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-primary text-white">
        <i class="bi bi-funnel"></i> Фильтры
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('catalog') }}" id="filter-form">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Категория
                    </button>
                    <div class="dropdown-menu p-3" style="min-width: 250px;">
                        @foreach($categories as $category)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="category[]" value="{{ $category->id }}" id="cat{{ $category->id }}" {{ in_array($category->id, request('category', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="cat{{ $category->id }}">
                                {{ $category->name }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Бренд
                    </button>
                    <div class="dropdown-menu p-3" style="min-width: 250px;">
                        @foreach($brands as $brand)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="brand[]" value="{{ $brand->id }}" id="brand{{ $brand->id }}" {{ in_array($brand->id, request('brand', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="brand{{ $brand->id }}">
                                {{ $brand->name }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Пол
                    </button>
                    <div class="dropdown-menu p-3" style="min-width: 250px;">
                        @foreach($genders as $gender)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="gender[]" value="{{ $gender->id }}" id="gender{{ $gender->id }}" {{ in_array($gender->id, request('gender', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="gender{{ $gender->id }}">
                                {{ $gender->name }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Цена
                    </button>
                    <div class="dropdown-menu p-3" style="min-width: 250px;">
                        <div class="mb-2">
                            <label class="form-label">от</label>
                            <input type="number" class="form-control form-control-sm" name="min_price" value="{{ request('min_price') }}" placeholder="0">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">до</label>
                            <input type="number" class="form-control form-control-sm" name="max_price" value="{{ request('max_price') }}" placeholder="100000">
                        </div>
                    </div>
                </div>
                <div class="ms-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Применить</button>
                    <a href="{{ route('catalog') }}" class="btn btn-outline-secondary">Сбросить</a>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
    @forelse($products as $product)
    <div class="col">
        <div class="card h-100">
            @if($product->image_url)
                <img src="{{ asset($product->image_url) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
            @else
                <div class="card-img-top bg-light d-flex align-items-center justify-content-center text-secondary" style="height: 200px;">
                    <i class="bi bi-image" style="font-size: 3rem;"></i>
                </div>
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <p class="card-text">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>
                <a href="{{ route('product.show', $product->id) }}" class="btn btn-primary">Подробнее</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle"></i> Товары не найдены. Попробуйте изменить параметры фильтрации.
        </div>
    </div>
    @endforelse
</div>
    <div class="d-flex justify-content-center mt-4">
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection