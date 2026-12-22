<head>
    <meta charset="UTF-8" />
    <link rel="icon" href="/img/logo/rond.webp" type="image/webp" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trans Era Legend - @yield('meta_title')</title>
    <meta name="description" content="@yield('meta_description')">
    @hasSection('meta_robots')<meta name="robots" content="@yield('meta_robots')">@endif
    {{-- Chaque page est sa propre URL canonique (sans les paramètres de filtre) --}}
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet" />
    {{-- Écran de chargement : déjà vu pendant cette session → on ne le remontre pas --}}
    {{-- Juste après la connexion animée : la page suivante (dashboard) apparaît en fondu --}}
    <script>try { var s = sessionStorage, d = document.documentElement; if (s.getItem('tel-intro')) d.classList.add('tel-no-intro'); if (s.getItem('tel-arrive')) { s.removeItem('tel-arrive'); d.classList.add('tel-arrive'); } } catch (e) {}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>