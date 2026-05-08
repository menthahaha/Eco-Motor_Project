@extends('layouts/main')

@section('title')
Регистрация
@endsection

@section('content')
<section class="auth">
    <div class="auth__card">
        <h1 class="auth__title">Регистрация</h1>
        <p class="auth__subtitle">Создайте новый аккаунт</p>

        <form action="/registration" method="post" class="auth__form">
            @csrf

            <label for="f">Фамилия</label>
            <input
                type="text"
                name="f"
                id="f"
                placeholder="Введите фамилию"
                value="{{ old('f') }}"
                required
            >
            @error('f')
                <p class="input-error">{{ $message }}</p>
            @enderror

            <label for="i">Имя</label>
            <input
                type="text"
                name="i"
                id="i"
                placeholder="Введите имя"
                value="{{ old('i') }}"
                required
            >
            @error('i')
                <p class="input-error">{{ $message }}</p>
            @enderror

            <label for="o">Отчество</label>
            <input
                type="text"
                name="o"
                id="o"
                placeholder="Введите отчество"
                value="{{ old('o') }}"
            >

            <label for="phone">Номер телефона</label>
            <input
                type="tel"
                name="phone"
                id="phone"
                placeholder="+7 (___) ___-__-__"
                value="{{ old('phone') }}"
                required
            >
            @error('phone')
                <p class="input-error">{{ $message }}</p>
            @enderror

            <label for="email">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                placeholder="Введите email"
                value="{{ old('email') }}"
                required
            >
            @error('email')
                <p class="input-error">{{ $message }}</p>
            @enderror

            <label for="login">Логин</label>
            <input
                type="text"
                name="login"
                id="login"
                placeholder="Введите логин"
                value="{{ old('login') }}"
                required
            >
            @error('login')
                <p class="input-error">{{ $message }}</p>
            @enderror

            <label for="password">Пароль</label>
            <input
                type="password"
                name="password"
                id="password"
                placeholder="Введите пароль"
                required
            >
            @error('password')
                <p class="input-error">{{ $message }}</p>
            @enderror

            <label for="password_confirmation">Подтвердите пароль</label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                placeholder="Повторите пароль"
                required
            >

            <button type="submit">Зарегистрироваться</button>
        </form>

        <p class="auth__bottom">
            Уже есть аккаунт?
            <a href="/login">Войти</a>
        </p>
    </div>
</section>
@endsection