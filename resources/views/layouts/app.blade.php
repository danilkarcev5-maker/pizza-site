<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Моя Пицца - @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="page-wrapper">
        <header>
            <nav>
                <div class="logo">Моя Пицца</div>
                <ul>
                    <li><a href="{{ route('home') }}">Главная</a></li>
                    <li><a href="{{ route('categories') }}">Категории</a></li>
                    <li><a href="{{ route('products') }}">Меню</a></li>
                    @auth
                        <li><a href="{{ route('profile') }}">Личный кабинет</a></li>
                        @if (Auth::user()->is_admin)
                            <li><a href="{{ route('admin') }}">Админ-панель</a></li>
                        @endif
                        <li>
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="nav-link">Выйти</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login.form') }}">Вход</a></li>
                        <li><a href="{{ route('register.form') }}">Регистрация</a></li>
                    @endauth
                </ul>
                <form action="{{ route('search') }}" method="GET" class="search-form">
                    <input type="text" name="query" placeholder="Поиск..." required>
                    <button type="submit" class="btn search-btn">Найти</button>
                </form>
            </nav>
        </header>

        <main>
            @yield('content')
        </main>

        <footer>
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Моя Пицца</h3>
                    <p>Вкусная еда с доставкой прямо к вам домой!</p>
                </div>
                <div class="footer-section">
                    <h3>Навигация</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><a href="{{ route('categories') }}">Категории</a></li>
                        <li><a href="{{ route('products') }}">Меню</a></li>
                        <li><a href="{{ route('profile') }}">Личный кабинет</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Контакты</h3>
                    <ul>
                        <li>Телефон: <a href="tel:+79991234567">+7 (999) 123-45-67</a></li>
                        <li>Email: <a href="mailto:info@mypizza.ru">info@mypizza.ru</a></li>
                        <li>Адрес: г. Москва, ул. Примерная, 10</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© {{ date('Y') }} Моя Пицца. Все права защищены.</p>
            </div>
        </footer>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>