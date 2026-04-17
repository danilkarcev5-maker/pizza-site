@extends('layouts.app')
@section('title', $product->name)
@section('content')
    <section class="product">
        <h1>{{ $product->name }}</h1>
        <p>{{ $product->description }}</p>
        <p>Цена: {{ $product->price }} ₽</p>
        @if ($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="max-width: 300px;">
        @endif
        <form action="{{ route('products.cart', $product) }}" method="POST">
            @csrf
            <input type="number" name="quantity" value="1" min="1" required>
            <button type="submit" class="btn delivery">Добавить в корзину</button>
        </form>
    </section>
@endsection