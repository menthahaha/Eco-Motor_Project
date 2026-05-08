<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ЭКО-МОТОР</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@include('partials.header')
<main>
    @yield('content')
</main>
@include('partials.footer')
<script src="{{ asset('js/auth.js') }}"></script>
<script src="{{ asset('js/footer.js') }}"></script>
<script src="{{ asset('js/home.js') }}"></script>
</body>
</html>
