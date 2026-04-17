@extends('layouts.app')
@section('title', 'Оформление заказа')
@section('content')
    <section class="order">
        <h1>Оформление заказа</h1>
        @if ($cartItems->isEmpty())
            <p>Корзина пуста</p>
        @else
            <ul>
                @foreach ($cartItems as $item)
                    <li>{{ $item->product->name }} - {{ $item->quantity }} шт. ({{ $item->product->price * $item->quantity }} ₽)</li>
                @endforeach
            </ul>
            <p>Итого: {{ $cartItems->sum(fn($item) => $item->quantity * $item->product->price) }} ₽</p>
            <form action="{{ route('order.store') }}" method="POST">
                @csrf
                <button type="submit" class="btn delivery">Подтвердить заказ</button>
            </form>
        @endif
    </section>
@endsection