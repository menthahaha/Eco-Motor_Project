@extends('layouts/main')

@section('title')
Авторизация
@endsection

@section('content')
 <section class="auth">
        <div class="auth__card">
            <h1 class="auth__title">Вход</h1>
            <p class="auth__subtitle">Введите email и пароль</p>

            @if(session('error'))
                <div class="alert alert--error">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert--success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="/login" method="post" class="auth__form">
                @csrf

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

                <button type="submit">Войти</button>
            </form>

            <p class="auth__bottom">
                Нет аккаунта?
                <a href="/registration">Зарегистрироваться</a>
            </p>
        </div>
    </section>
@endsection