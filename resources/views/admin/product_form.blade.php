@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>{{ isset($product) ? 'Редактировать товар' : 'Добавить товар' }}</h1>
    
    <form action="{{ isset($product) ? route('admin.product.update', $product->id) : route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name ?? '' }}" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control" rows="3">{{ $product->description ?? '' }}</textarea>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Цена (₽)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price ?? '' }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Количество на складе</label>
                <input type="number" name="stock_quantity" class="form-control" value="{{ $product->stock_quantity ?? 0 }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Изображение</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                @if(isset($product) && $product->image_url)
                    <div class="mt-2">
                        <img src="{{ asset($product->image_url) }}" style="height: 100px;">
                        <p class="text-muted small">Оставьте поле пустым, чтобы не менять изображение</p>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Категория</label>
                <select name="category_id" class="form-control">
                    <option value="">Без категории</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (isset($product) && $product->category_id == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Бренд</label>
                <select name="brand_id" class="form-control">
                    <option value="">Без бренда</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ (isset($product) && $product->brand_id == $brand->id) ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Пол</label>
                <select name="gender_id" class="form-control">
                    <option value="">Унисекс</option>
                    @foreach($genders as $gender)
                        <option value="{{ $gender->id }}" {{ (isset($product) && $product->gender_id == $gender->id) ? 'selected' : '' }}>{{ $gender->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary">{{ isset($product) ? 'Сохранить' : 'Добавить' }}</button>
        <a href="{{ route('admin.products') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection