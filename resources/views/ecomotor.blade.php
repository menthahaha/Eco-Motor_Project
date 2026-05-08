<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Эко-Мотор - Клиентская часть</title>
    <link rel="stylesheet" href="{{ asset('ecomotor-app/app.css') }}">
    <script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU" type="text/javascript"></script>
</head>
<body>
<header class="site-header">
    <div class="container header-row">
        <a href="#" id="brandHome" class="brand">ЭКО-МОТОР</a>
        <nav id="nav" class="nav nav-top"></nav>
        <div class="header-actions">
            <button id="themeToggle" class="theme-btn" type="button">☼</button>
            <button id="goAuth" class="ghost-btn" type="button">Личный кабинет</button>
        </div>
    </div>
</header>

<main class="container">
    <section class="hero">
        <div class="hero-inner">
            <div>
                <h2>Сезонное хранение колес</h2>
                <p>Профессиональное хранение в специализированных ячейках. Удобное онлайн-бронирование и управление через личный кабинет.</p>
                <div class="hero-actions">
                    <button id="heroBook" class="btn-secondary" type="button">Забронировать ячейку</button>
                    <button id="heroMore" class="btn-outline" type="button">Узнать больше</button>
                </div>
            </div>
            <div class="hero-image">
                <div class="hero-image-placeholder">ЭКО-МОТОР</div>
            </div>
        </div>
    </section>
    <div id="alerts"></div>
    <section id="content"></section>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h3 class="footer-title">Остались вопросы? Пишите нам</h3>
            <p class="muted">ООО «ЭКО-МОТОР». Демонстрационный интерфейс курсовой работы.</p>
        </div>
        <div>
            <p><b>Телефон:</b> +7 (496) 549-61-50</p>
            <p><b>Адрес:</b> г. Пересвет, ул. Гагарина, д. 5А</p>
            <p class="muted">Copyright © 2022 - 2026 ООО «ЭКО-МОТОР»</p>
        </div>
    </div>
</footer>

<script src="{{ asset('ecomotor-app/app.full.js') }}"></script>
</body>
</html>
