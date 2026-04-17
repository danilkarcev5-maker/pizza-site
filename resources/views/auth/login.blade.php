@extends('layouts.app')
@section('title', 'Вход')
@section('content')
    <section class="auth-section">
        <div class="auth-container">
            <h1>Вход в аккаунт</h1>
            <p class="subtitle">Добро пожаловать обратно!</p>
            @if ($errors->any())
                <div class="alert error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('login') }}" method="POST" class="auth-form">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div class="form-options">
                    <label>
                        <input type="checkbox" name="remember"> Запомнить меня
                    </label>
                    <a href="#" class="forgot-password">Забыли пароль?</a>
                </div>
                <button type="submit" class="btn submit-btn">Войти</button>
                <p class="register-link">Нет аккаунта? <a href="{{ route('register.form') }}">Зарегистрируйтесь</a></p>
            </form>
        </div>
    </section>
@endsection