@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card mt-5">
                <div class="card-header">
                    <h4 class="mb-0">Вход в систему</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="/login">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Войти</button>
                    </form>

                    <div class="mt-3">
                        <small class="text-muted">
                            <strong>Тестовые аккаунты:</strong><br>
                            intern@example.com (Стажер)<br>
                            manager@example.com (Менеджер)<br>
                            head@example.com (Руководитель)<br>
                            director@example.com (Директор)<br>
                            <strong>Пароль для всех:</strong> password
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
