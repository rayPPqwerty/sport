@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Редактировать пользователя</h1>
    
    <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
        @csrf 
        <div class="mb-3">
            <label class="form-label">Роль</label>
            <select name="role" class="form-control">
                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>user</option>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>admin</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('admin.users') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection