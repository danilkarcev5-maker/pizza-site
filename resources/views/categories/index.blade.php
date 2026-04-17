@extends('layouts.app')
@section('title', 'Категории')
@section('content')
    <section class="categories">
        <h1>Категории</h1>
        <div class="category-grid">
            @forelse ($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="category-card">
                    <div class="category-placeholder">{{ $category->name }}</div>
                    <h2>{{ $category->name }}</h2>
                    <p>{{ $category->products->count() }} {{ Str::plural('продукт', $category->products->count()) }}</p>
                </a>
            @empty
                <p>Категорий пока нет</p>
            @endforelse
        </div>
    </section>
@endsection