@extends('layouts.app')
@section('title', 'Меню')
@section('content')
    <section class="products">
        <h1>Меню</h1>
        <div class="product-grid">
            @forelse ($products as $product)
                <div class="product-card">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
                    @else
                        <div class="product-placeholder">Нет изображения</div>
                    @endif
                    <h2>{{ $product->name }}</h2>
                    <p class="category">{{ $product->category->name }}</p>
                    <p class="price">{{ number_format($product->price, 2, ',', ' ') }} ₽</p>
                    <form action="{{ route('products.cart', $product) }}" method="POST" class="add-to-cart-form">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                        <button type="submit" class="btn add-to-cart">В корзину</button>
                    </form>
                </div>
            @empty
                <p>Продуктов пока нет</p>
            @endforelse
        </div>
    </section>
@endsection