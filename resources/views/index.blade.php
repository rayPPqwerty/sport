@extends('layouts.app')

@section('content')
<style>
    .carousel-fixed-height {
        height: 400px;
        overflow: hidden;
    }
    .carousel-fixed-height .carousel-item {
        height: 400px;
    }
    .carousel-fixed-height .carousel-item img {
        height: 100%;
        width: 100%;
        object-fit: cover;
    }
    .brand-card {
        cursor: pointer;
        transition: transform 0.2s;
    }
    .brand-card:hover {
        transform: scale(1.05);
    }
    .brand-logo {
        height: 150px;
        object-fit: contain;
        padding: 10px;
    }
</style>

<div class="container-fluid p-0">
    <div id="mainCarousel" class="carousel slide carousel-fixed-height" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="../public/assets/img/back.avif" alt="Slide 1">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Грандиозная распродажа</h5>
                    <p>Скидки до 50% на товары Nike</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="../public/assets/img/back.avif" alt="Slide 2">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Новая коллекция Adidas</h5>
                    <p>Уже в продаже</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="../public/assets/img/back.avif" alt="Slide 3">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Бесплатная доставка</h5>
                    <p>При заказе от 3000 ₽</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Предыдущий</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Следующий</span>
        </button>
    </div>
</div>

<div class="container my-5">
    <h2 class="text-center mb-4">Новинки</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @foreach($latestProducts as $product)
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
        @endforeach
    </div>
    <h2 class="text-center my-4">Наши бренды</h2>
    <div class="row row-cols-2 row-cols-md-6 g-4">
        @foreach($brands as $brand)
        <div class="col">
            <div class="card h-100 text-center brand-card">
                @if($brand->logo_url)
                    <img src="{{ $brand->logo_url }}" class="card-img-top brand-logo" alt="{{ $brand->name }}">
                @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                        <i class="bi bi-building" style="font-size: 2rem;"></i>
                    </div>
                @endif
                <div class="card-body p-2">
                    <a href="{{ route('catalog', ['brand[]' => $brand->id]) }}" class="stretched-link"></a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection