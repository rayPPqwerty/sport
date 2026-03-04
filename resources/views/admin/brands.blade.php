@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Бренды</h1>
        <a href="{{ route('admin.brand.create') }}" class="btn btn-success">+ Добавить бренд</a>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Логотип</th>
                <th>Название</th>
                <th>Описание</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($brands as $brand)
            <tr>
                <td>{{ $brand->id }}</td>
                <td>
                    @if($brand->logo_url)
                        <img src="{{ asset($brand->logo_url) }}" style="height: 50px; width: 50px; object-fit: contain;">
                    @else
                        <span class="text-muted">Нет лого</span>
                    @endif
                </td>
                <td>{{ $brand->name }}</td>
                <td>{{ $brand->description ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.brand.edit', $brand->id) }}" class="btn btn-sm btn-primary">Ред</a>
                    <form action="{{ route('admin.brand.delete', $brand->id) }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить бренд?')">Уд</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection