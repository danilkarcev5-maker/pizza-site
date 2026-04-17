@extends('layouts.app')
@section('title', 'Поиск')
@section('content')
    <section class="search">
        <h1>Результаты поиска: "{{ $query }}"</h1>
        @if ($products->isEmpty())
            <p>Ничего не найдено</p>
        @else
            <ul>
                @foreach ($products as $product)
                    <li>
                        <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a> - {{ $product->price }} ₽ ({{ $product->category->name }})
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection