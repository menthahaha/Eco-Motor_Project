<!-- @extends('layouts/main')

@section('title')
Главная страница
@endsection

@section('content')

<h1>Home page</h1>

<header class="header">
    <div class="container header__wrap">
        <div class="logo-block">
            <img src="{{ asset('images/logo.jpg') }}" alt="Логотип" class="logo">
            <span class='site-name'>Ноготочки</span>
        </div>

        <nav class='nav'>
            <a href="/">Главная страница</a>
            <a href="/registration">Регистрация</a>
            <a href="/login">Вход</a> 
        </nav>
    </div>

</header>

<main>
    <section class='banner'>
        <div class='slides'>
            <img src="{{ asset('images/banner1.jpg' )}}" alt="Баннер 1" class='slide active'>
            <img src="{{ asset('images/banner2.jpg' )}}" alt="Баннер 2" class='slide'>
            <img src="{{ asset('images/banner3.jpg' )}}" alt="Баннер 3" class='slide'>
        </div>

        <div class="banner-content">
                <h1>Красота начинается с идеальных ноготков</h1>
                <p>Уход, стиль и вдохновение для ваших рук каждый день</p>
        </div>
    </section>
</main>



@include('includes/aside')

<footer class="footer">
        <div class="container">
            <p>© 2026 Ноготочки. Все права защищены.</p>
        </div>
</footer>

@endsection -->