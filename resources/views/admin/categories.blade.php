@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-3">Категории</h1>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Добавить категорию</div>
                <div class="card-body">
                    <form action="{{ route('admin.category.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Название" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="description" class="form-control" placeholder="Описание"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Добавить</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                    <tr>
                        <td>{{ $cat->id }}</td>
                        <td>{{ $cat->name }}</td>
                        <td>{{ $cat->description }}</td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#editCat{{ $cat->id }}">Ред</button>
                            <form action="{{ route('admin.category.delete', $cat->id) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить категорию?')">Уд</button>
                            </form>
                            <div class="collapse mt-2" id="editCat{{ $cat->id }}">
                                <form action="{{ route('admin.category.update', $cat->id) }}" method="POST">
                                    @csrf
                                    <input type="text" name="name" value="{{ $cat->name }}" class="form-control mb-1" required>
                                    <textarea name="description" class="form-control mb-1">{{ $cat->description }}</textarea>
                                    <button type="submit" class="btn btn-sm btn-success">Сохранить</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection