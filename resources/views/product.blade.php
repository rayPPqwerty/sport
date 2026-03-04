@extends('layouts.app')

@section('content')
<style> a {
    text-decoration:none;
}
 </style>
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Главная</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Каталог</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

<div class="card mb-4 shadow-sm">
    <div class="row g-0">
        <div class="col-md-5 col-lg-4">
            @if($product->image_url)
                <img src="{{ asset($product->image_url) }}" class="img-fluid rounded-start h-100 w-100" style="object-fit: cover;" alt="{{ $product->name }}">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center h-100" style="min-height: 300px;">
                    <i class="bi bi-image text-secondary" style="font-size: 5rem;"></i>
                </div>
            @endif
        </div>
        <div class="col-md-7 col-lg-8">
            <div class="card-body text-center d-flex flex-column align-items-center">
                <h1 class="card-title h3">{{ $product->name }}</h1>

                @if($product->brand_name)
                    <p class="card-text">
                        <strong>Бренд:</strong>
                        <a href="{{ route('catalog', ['brand[]' => $product->brand_id]) }}">{{ $product->brand_name }}</a>
                    </p>
                @endif

                @if($product->category_name)
                    <p class="card-text"><strong>Категория:</strong> {{ $product->category_name }}</p>
                @endif

                @if($product->gender_name)
                    <p class="card-text"><strong>Пол:</strong> {{ $product->gender_name }}</p>
                @endif

                <p class="card-text"><strong>В наличии:</strong> {{ $product->stock_quantity }} шт.</p>

                <h2 class="text-primary my-3">{{ number_format($product->price, 0, ',', ' ') }} ₽</h2>

                @if($product->description)
                    <div class="mb-3">
                        <h5>Описание</h5>
                        <p class="card-text">{{ $product->description }}</p>
                    </div>
                @endif

    @auth
        
    
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-3">
    @csrf
    <div class="input-group mb-3" style="max-width: 300px;">
        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" class="form-control">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-cart-plus"></i> Добавить в корзину
        </button>
    </div>
</form>
@else
    <a href = "{{ route('login')}}">
            <button type="submit" class="btn btn-primary">
            <i></i>Для добавления в корзину авторизируйтесь
            </button>
    </a>
@endauth
            </div>
        </div>
    </div>
</div>

    
</div>
@endsection