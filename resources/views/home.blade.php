@extends('layouts.app')
@section('title', 'Главная')
@section('content')
    <section class="hero">
        <h1>Вкусная пицца с доставкой!</h1>
        <p>Закажи сейчас и получи скидку 10%</p>
        <div class="buttons">
            <a href="{{ route('products') }}" class="btn delivery">Доставка</a>
            <a href="{{ route('products') }}" class="btn pickup">В ресторане</a>
        </div>
    </section>
@endsection