@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>{{ isset($brand) ? 'Редактировать бренд' : 'Добавить бренд' }}</h1>
    
    <form action="{{ isset($brand) ? route('admin.brand.update', $brand->id) : route('admin.brand.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" name="name" class="form-control" value="{{ $brand->name ?? '' }}" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control" rows="3">{{ $brand->description ?? '' }}</textarea>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Логотип</label>
            <input type="file" name="logo" class="form-control" accept="image/*">
            @if(isset($brand) && $brand->logo_url)
                <div class="mt-2">
                    <img src="{{ asset($brand->logo_url) }}" style="height: 100px;">
                    <p class="text-muted small">Оставьте поле пустым, чтобы не менять логотип</p>
                </div>
            @endif
        </div>
        
        <button type="submit" class="btn btn-primary">{{ isset($brand) ? 'Сохранить' : 'Добавить' }}</button>
        <a href="{{ route('admin.brands') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection