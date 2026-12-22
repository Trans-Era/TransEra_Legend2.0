<!DOCTYPE html>
{{-- Espace compte, charte noir et rouge : barre latérale de pilotage + fond animé du site --}}
<html lang="fr" class="dark" x-data="layout()">
    <x-layouts.head />
    <body class="tel tel-ready tel-dash">
        <x-tel.background />

        @php($user = auth()->user())
        @php($initials = collect(preg_split('/\s+/', trim($user->name ?: $user->email)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join(''))

        {{-- Barre du haut, mobile seulement --}}
        <header class="tel-dash-mtop">
            <a href="{{ url('/') }}" class="tel-logo">TRANS<span class="tel-red">_</span>ERA <span>LEGEND</span></a>
            <button type="button" class="tel-iconbtn" data-tel-dash-toggle aria-controls="tel-dash-side" aria-expanded="false" aria-label="Ouvrir le menu du compte">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h12"/></svg>
            </button>
        </header>

        <aside class="tel-dash-side" id="tel-dash-side" aria-label="Espace client">
            <a href="{{ url('/') }}" class="tel-logo">TRANS<span class="tel-red">_</span>ERA <span>LEGEND</span></a>
            <span class="tel-tag">[ ESPACE PILOTE ]</span>

            <div class="tel-dash-user">
                <span class="tel-dash-avatar" aria-hidden="true">{{ $initials }}</span>
                <div>
                    <small>CONNECTÉ EN TANT QUE</small>
                    <strong>{{ $user->name ?: 'Pilote' }}</strong>
                </div>
            </div>

            <nav class="tel-dash-nav">
                <a href="{{ route('dashboard') }}" @class(['is-on' => request()->routeIs('dashboard')]) @if (request()->routeIs('dashboard')) aria-current="page" @endif><span>01</span> TABLEAU DE BORD</a>
                <a href="{{ route('account.edit') }}" @class(['is-on' => request()->routeIs('account.*')]) @if (request()->routeIs('account.*')) aria-current="page" @endif><span>02</span> MON COMPTE</a>
                <a href="{{ route('cars.index') }}"><span>03</span> LA FLOTTE</a>
                <a href="{{ route('contact.index') }}"><span>04</span> CONTACT</a>
                <a href="{{ url('/') }}"><span>05</span> RETOUR AU SITE</a>
            </nav>

            <div class="tel-dash-foot">
                <button type="button" class="tel-iconbtn" id="tel-sound" data-tel-sound aria-pressed="false" aria-label="Activer l'ambiance sonore"><svg class="tel-wave" width="26" height="14" viewBox="0 0 52 14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><path d="M0 7 Q 6.5 0 13 7 T 26 7 T 39 7 T 52 7 T 65 7 T 78 7"/></svg></button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="tel-dash-logout">DÉCONNEXION ▸</button>
                </form>
            </div>
        </aside>
        <div class="tel-dash-veil" data-tel-dash-toggle aria-hidden="true"></div>

        <main class="tel-dash-main">
            @if (session('status'))
                <p class="tel-dash-flash" role="status">// {{ session('status') }}</p>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>
