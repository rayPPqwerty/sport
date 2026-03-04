@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Админ-панель</h1>
    
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Товары</h5>
                    <a href="{{ route('admin.products') }}" class="btn btn-primary">Управление</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Категории</h5>
                    <a href="{{ route('admin.categories') }}" class="btn btn-primary">Управление</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Бренды</h5>
                    <a href="{{ route('admin.brands') }}" class="btn btn-primary">Управление</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Заказы</h5>
                    <a href="{{ route('admin.orders') }}" class="btn btn-primary">Управление</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Пользователи</h5>
                    <a href="{{ route('admin.users') }}" class="btn btn-primary">Управление</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection