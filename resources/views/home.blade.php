@extends('layouts.app')

@section('content')
    <section id="hero" class="hero">
        <div class="container hero-grid">
            <div>
                <h1>Сезонное хранение колес</h1>
                <p>Профессиональное хранение в специализированных ячейках.
                    Удобное онлайн-бронирование и управление через личный кабинет.</p>
                <div class="hero-actions">
                    <a href="/login-page" class="btn-orange">Забронировать ячейку</a>
                    <a href="#advantages" class="btn-outline">Узнать больше</a>
                </div>
            </div>
            <div class="hero-media">
                <div class="image-placeholder">
                    <a href="/images/hero-service.jpg">Изображение сервиса хранения колес</a></div>
            </div>
        </div>
    </section>

    <section id="advantages" class="section-dark">
        <div class="container">
            <h2 class="section-title">Наши преимущества</h2>
            <div class="cards-3">
                <article class="adv-card"><div class="icon-circle">🛡</div><h3>Безопасное хранение</h3><p>Специализированные ячейки с контролем температуры и влажности</p></article>
                <article class="adv-card"><div class="icon-circle">📱</div><h3>Онлайн-бронирование</h3><p>Удобное бронирование через личный кабинет в любое время</p></article>
                <article class="adv-card"><div class="icon-circle">🗺</div><h3>Выбор ячейки</h3><p>Визуальная схема склада для выбора удобной ячейки</p></article>
                <article class="adv-card"><div class="icon-circle">🕒</div><h3>Круглосуточный доступ</h3><p>Возможность забрать колеса в удобное для вас время</p></article>
                <article class="adv-card"><div class="icon-circle">🚗</div><h3>Удобный подъезд</h3><p>Просторная парковка и удобный подъезд к складу</p></article>
                <article class="adv-card"><div class="icon-circle">✅</div><h3>Гарантия качества</h3><p>Профессиональное оборудование и опытные специалисты</p></article>
            </div>
        </div>
    </section>

    <section id="tariffs" class="section-dark">
        <div class="container">
            <h2 class="section-title">Тарифы</h2>
            <p class="section-subtitle">Выберите подходящий тариф для хранения ваших колес</p>
            <div class="info-banner">Для выбора тарифа необходимо <a href="/login-page">войти в личный кабинет</a></div>
            <div class="cards-3 tariffs-grid">
                <article class="tariff-card">
                    <h3>Легковой автомобиль</h3>
                    <p class="price">550₽ <span>за месяц</span></p>
                    <ul><li>4 колеса R13-R16</li><li>Стандартная ячейка</li><li>Базовый уход</li></ul>
                    <a href="/login-page" class="btn-blue">Войти для выбора</a>
                </article>
                <article class="tariff-card tariff-popular">
                    <span class="popular-badge">Популярный</span>
                    <h3>Внедорожник</h3>
                    <p class="price">700₽ <span>за месяц</span></p>
                    <ul><li>4 колеса R17-R20</li><li>Увеличенная ячейка</li><li>Мойка при приеме</li></ul>
                    <a href="/login-page" class="btn-blue">Войти для выбора</a>
                </article>
                <article class="tariff-card">
                    <h3>Комплект + диски</h3>
                    <p class="price">850₽ <span>за месяц</span></p>
                    <ul><li>Колеса на дисках</li><li>Premium ячейка</li><li>Полный сервис</li></ul>
                    <a href="/login-page" class="btn-blue">Войти для выбора</a>
                </article>
            </div>
            <div class="tire-banner">Склад сезонного хранения колес</div>
        </div>
    </section>

    <section id="contacts" class="section-dark">
        <div class="container">
            <h2 class="section-title">Как нас найти</h2>
            <div class="contacts-grid">
                <article class="contact-card">
                    <h3>Контактная информация</h3>
                    <p><span>📞</span> <strong>Телефон</strong><br><a href="tel:+74965496150">+7 (496) 549-61-50</a></p>
                    <p><span>📍</span> <strong>Адрес</strong><br>г. Пересвет, ул. Гагарина д. 5А</p>
                    <p><span>🕘</span> <strong>Режим работы</strong><br>Пн-Пт: 8:00 - 20:00<br>Сб-Вс: 9:00 - 18:00</p>
                </article>
                <article class="map-wrap">
                    <iframe title="Карта проезда" src="https://yandex.ru/map-widget/v1/?ll=38.185543%2C56.410810&mode=poi&poi%5Bpoint%5D=38.185379%2C56.411006&z=17"></iframe>
                </article>
            </div>
        </div>
    </section>
@endsection
