@extends('layouts.app')

@section('content')
    <section class="auth-page section-dark">
        <div class="container">
            <div class="auth-card">
                <h1>Регистрация</h1>
                <form id="registerForm" class="auth-form">
                    <label for="registerName">Имя</label>
                    <input id="registerName" name="name" type="text" required>

                    <label for="registerEmail">Email</label>
                    <input id="registerEmail" name="email" type="email" required>

                    <label for="registerPhone">Телефон</label>
                    <input id="registerPhone" name="phone" type="text" required>

                    <label for="registerPassword">Пароль</label>
                    <div class="password-wrap">
                        <input id="registerPassword" name="password" type="password" required minlength="8">
                        <button type="button" class="toggle-password" data-target="registerPassword">👁</button>
                    </div>

                    <p id="registerMessage" class="form-message"></p>
                    <button type="submit" class="btn-blue full">Зарегистрироваться</button>
                </form>
                <p class="auth-switch">Уже есть аккаунт? <a href="/login-page">Войти</a></p>
            </div>
        </div>
    </section>
@endsection
