@extends('layouts.app')

@section('content')
    <section class="auth-page section-dark">
        <div class="container">
            <div class="auth-card">
                <h1>Вход в личный кабинет</h1>
                <form id="loginForm" class="auth-form">
                    <label for="loginEmail">Email</label>
                    <input id="loginEmail" name="email" type="email" required>

                    <label for="loginPassword">Пароль</label>
                    <div class="password-wrap">
                        <input id="loginPassword" name="password" type="password" required>
                        <button type="button" class="toggle-password" data-target="loginPassword">👁</button>
                    </div>
                    <ul class="password-hints">
                        <li>✓ Минимум 8 символов</li>
                        <li>✓ Латинские буквы</li>
                        <li>✓ Заглавная буква</li>
                        <li>✓ Цифра</li>
                        <li>✓ Спецсимвол (!@#$%^&*()_+=-)</li>
                    </ul>

                    <p id="loginMessage" class="form-message"></p>
                    <button type="submit" class="btn-blue full">Войти</button>
                </form>
                <p class="auth-switch">Нет аккаунта? <a href="/register-page">Зарегистрироваться</a></p>
            </div>
        </div>
    </section>
@endsection
