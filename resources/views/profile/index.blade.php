@extends('layouts.app')
@section('title', 'Личный кабинет')
@section('content')
    <section class="profile-section">
        <div class="profile-container">
            <h1 class="profile-title">Личный кабинет</h1>
            @if (session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Личные данные -->
            <div class="profile-card">
                <h2 class="card-title">Ваши данные</h2>
                <div class="profile-info">
                    <p><strong>Имя:</strong> {{ $user->name }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                </div>
                <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
                    @csrf
                    @method('POST')
                    <div class="form-group">
                        <label for="name">Новое имя</label>
                        <input type="text" name="name" id="name" value="{{ $user->name }}" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Новый email</label>
                        <input type="email" name="email" id="email" value="{{ $user->email }}" required>
                    </div>
                    <button type="submit" class="btn save-btn">Сохранить изменения</button>
                </form>
            </div>

            <!-- Корзина -->
            <div class="profile-card">
                <h2 class="card-title">Ваша корзина</h2>
                @if ($cartItems->isEmpty())
                    <p class="empty-cart">Корзина пуста</p>
                @else
                    <div class="cart-grid">
                        @foreach ($cartItems as $item)
                            <div class="cart-item">
                                <div class="item-details">
                                    <h3>{{ $item->product->name }}</h3>
                                    @if ($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="item-image">
                                    @else
                                        <div class="item-placeholder">Нет изображения</div>
                                    @endif
                                    <p>Цена за единицу: {{ number_format($item->product->price, 2, ',', ' ') }} ₽</p>
                                </div>
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="quantity-form">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="quantity-input">
                                    <button type="submit" class="btn update-btn">Обновить</button>
                                </form>
                                <p class="item-total">Итого: {{ number_format($item->product->price * $item->quantity, 2, ',', ' ') }} ₽</p>
                                <form action="{{ route('cart.destroy', $item) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn delete-btn">Удалить</button>
                                </form>
                            </div>
                        @endforeach
                        <div class="cart-summary">
                            <p class="total-label"><strong>Общая сумма:</strong> {{ number_format($cartItems->sum(fn($item) => $item->quantity * $item->product->price), 2, ',', ' ') }} ₽</p>
                            <a href="{{ route('order.create') }}" class="btn checkout-btn">Оформить заказ</a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- История заказов -->
            <div class="profile-card">
                <h2 class="card-title">История заказов</h2>
                @php
                    $orders = $user->orders()->with('orderItems.product')->get();
                @endphp
                @if ($orders->isEmpty())
                    <p class="empty-orders">У вас пока нет заказов</p>
                @else
                    <div class="order-history">
                        @foreach ($orders as $order)
                            <div class="order-item">
                                <h3>Заказ #{{ $order->id }} - {{ $order->created_at->format('d.m.Y H:i') }}</h3>
                                <p>Статус: {{ $order->status }}</p>
                                <p>Общая сумма: {{ number_format($order->total, 2, ',', ' ') }} ₽</p>
                                <ul class="order-details">
                                    @foreach ($order->orderItems as $orderItem)
                                        <li>{{ $orderItem->product->name }} ({{ $orderItem->quantity }} шт. x {{ number_format($orderItem->price, 2, ',', ' ') }} ₽)</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection