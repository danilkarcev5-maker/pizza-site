@extends('layouts.app')
@section('title', 'Регистрация')
@section('content')
    <section class="auth-section">
        <div class="auth-container">
            <h1>Создать аккаунт</h1>
            <p class="subtitle">Присоединяйтесь к нам, чтобы наслаждаться вкусной пиццей!</p>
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
            <form action="{{ route('register') }}" method="POST" class="auth-form">
                @csrf
                <div class="form-group">
                    <label for="name">Имя</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Подтвердите пароль</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required>
                </div>
                <button type="submit" class="btn submit-btn">Зарегистрироваться</button>
                <p class="login-link">Уже есть аккаунт? <a href="{{ route('login.form') }}">Войдите здесь</a></p>
            </form>
        </div>
    </section>
@endsection