@extends('layouts.app')
@section('title', 'Корзина')
@section('content')
    <section class="cart-section">
        <div class="cart-container">
            <h1>Ваша корзина</h1>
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

            @if ($cartItems->isEmpty())
                <p class="empty-cart">Корзина пуста</p>
            @else
                <div class="cart-items">
                    @foreach ($cartItems as $item)
                        <div class="cart-item">
                            <span class="item-name">{{ $item->product->name }}</span>
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="quantity-form">
                                @csrf
                                @method('PUT')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="quantity-input">
                                <button type="submit" class="btn update-btn">Обновить</button>
                            </form>
                            <span class="item-price">{{ number_format($item->product->price * $item->quantity, 2, ',', ' ') }} ₽</span>
                            <form action="{{ route('cart.destroy', $item) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn delete-btn">Удалить</button>
                            </form>
                        </div>
                    @endforeach
                    <div class="cart-total">
                        <strong>Итого: {{ number_format($cartItems->sum(fn($item) => $item->quantity * $item->product->price), 2, ',', ' ') }} ₽</strong>
                    </div>
                </div>
                <a href="{{ route('order.create') }}" class="btn checkout-btn">Оформить заказ</a>
            @endif
        </div>
    </section>
@endsection