@extends('layouts.app')
@section('title', 'Админ-панель')
@section('content')
    <section class="admin-section">
        <div class="admin-container">
            <h1>Админ-панель</h1>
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

            <!-- Профиль администратора -->
            <div class="admin-profile">
                <h2>Ваш профиль</h2>
                <div class="profile-info">
                    <p><strong>Имя:</strong> {{ Auth::user()->name }}</p>
                    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <a href="{{ route('profile') }}" class="btn profile-edit">Редактировать профиль</a>
                </div>
            </div>

            <!-- Управление категориями -->
            <div class="admin-section-content">
                <h2>Управление категориями</h2>
                <form action="{{ route('admin.category.store') }}" method="POST" class="admin-form">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Новая категория" required>
                        <button type="submit" class="btn submit-btn">Добавить</button>
                    </div>
                </form>
                <div class="category-list">
                    @forelse ($categories as $category)
                        <div class="category-item">
                            <form action="{{ route('admin.category.update', $category) }}" method="POST" class="inline-form">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $category->name }}" required>
                                <button type="submit" class="btn update-btn">Обновить</button>
                            </form>
                            <form action="{{ route('admin.category.destroy', $category) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn delete-btn">Удалить</button>
                            </form>
                        </div>
                    @empty
                        <p>Категорий нет</p>
                    @endforelse
                </div>
            </div>

            <!-- Управление продуктами -->
            <div class="admin-section-content">
                <h2>Управление продуктами</h2>
                <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data" class="admin-form">
                    @csrf
                    <div class="form-group">
                        <select name="category_id" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="name" placeholder="Название" required>
                        <textarea name="description" placeholder="Описание"></textarea>
                        <input type="number" name="price" placeholder="Цена" step="0.01" required>
                        <input type="file" name="image">
                        <button type="submit" class="btn submit-btn">Добавить</button>
                    </div>
                </form>
                <div class="product-list">
                    @forelse ($products as $product)
                        <div class="product-item">
                            <form action="{{ route('admin.product.update', $product) }}" method="POST" enctype="multipart/form-data" class="inline-form">
                                @csrf
                                @method('PUT')
                                <select name="category_id" required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="name" value="{{ $product->name }}" required>
                                <textarea name="description">{{ $product->description }}</textarea>
                                <input type="number" name="price" value="{{ $product->price }}" step="0.01" required>
                                <input type="file" name="image">
                                <button type="submit" class="btn update-btn">Обновить</button>
                            </form>
                            <form action="{{ route('admin.product.destroy', $product) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn delete-btn">Удалить</button>
                            </form>
                        </div>
                    @empty
                        <p>Продуктов нет</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection