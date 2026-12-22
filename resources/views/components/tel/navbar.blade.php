@props(['brands', 'types'])

@php
    $isCars = request()->routeIs('cars.*');
    $isContact = request()->routeIs('contact.*');
    $soundIcon = '<svg class="tel-wave" width="26" height="14" viewBox="0 0 52 14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><path d="M0 7 Q 6.5 0 13 7 T 26 7 T 39 7 T 52 7 T 65 7 T 78 7"/></svg>';
@endphp

<nav class="tel-nav" aria-label="Navigation principale">
    <div class="tel-wrap">
        <a href="{{ url('/') }}" class="tel-logo">TRANS<span class="tel-red">_</span>ERA <span>LEGEND</span></a>

        <div class="tel-menu">
            <div class="tel-drop">
                <a href="{{ route('cars.index') }}" @class(['is-active' => $isCars]) aria-haspopup="true">01 VÉHICULES</a>
                <div class="tel-sub">
                    <a href="{{ route('cars.index') }}">Toute la flotte</a>
                    @foreach ($types as $type)
                        <a href="{{ route('cars.index', ['type' => $type->slug]) }}"><span>{{ $type->name }}@if ($type->description)<small>{{ $type->description }}</small>@endif</span></a>
                    @endforeach
                </div>
            </div>
            <div class="tel-drop">
                <a href="{{ url('/#marques') }}" aria-haspopup="true">02 MARQUES</a>
                <div class="tel-sub">
                    @foreach ($brands as $brand)
                        <a href="{{ route('cars.index', ['brand' => $brand->slug]) }}"><img src="{{ asset($brand->icon) }}" alt="" width="28" height="28">{{ $brand->name }}</a>
                    @endforeach
                </div>
            </div>
            <a href="{{ url('/#avis') }}">03 AVIS</a>
            <a href="{{ route('contact.index') }}" @class(['is-active' => $isContact])>04 CONTACT</a>

            {{-- Compte : tant que l'espace client est éteint, /login affiche « bientôt disponible » --}}
            @php($inSpace = Route::has('dashboard') && auth()->check())
                <a href="{{ $inSpace ? route('dashboard') : route('login') }}" class="tel-iconbtn" aria-label="{{ $inSpace ? 'Mon espace' : 'Espace client' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                </a>
            <button type="button" class="tel-iconbtn" id="tel-sound" data-tel-sound aria-pressed="false" aria-label="Activer l'ambiance sonore">{!! $soundIcon !!}</button>
        </div>

        <button type="button" class="tel-iconbtn tel-burger" id="tel-burger" aria-expanded="false" aria-controls="tel-mobile" aria-label="Ouvrir le menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
        </button>
    </div>

    <div class="tel-mobile" id="tel-mobile" hidden>
        <h3>[ VÉHICULES ]</h3>
        <a href="{{ route('cars.index') }}">Toute la flotte</a>
        @foreach ($types as $type)
            <a href="{{ route('cars.index', ['type' => $type->slug]) }}">{{ $type->name }}</a>
        @endforeach
        <h3>[ MARQUES ]</h3>
        @foreach ($brands as $brand)
            <a href="{{ route('cars.index', ['brand' => $brand->slug]) }}">{{ $brand->name }}</a>
        @endforeach
        <h3>[ TRANS ERA LEGEND ]</h3>
        <a href="{{ url('/#avis') }}">Avis clients</a>
        <a href="{{ route('about.index') }}">À propos</a>
        <a href="{{ route('contact.index') }}">Contact</a>
        <a href="{{ $inSpace ? route('dashboard') : route('login') }}">Espace client</a>
        <button type="button" class="tel-iconbtn" data-tel-sound aria-pressed="false" aria-label="Activer l'ambiance sonore" style="margin-top: 24px; width: auto; padding: 0 16px; gap: 10px">{!! $soundIcon !!} AMBIANCE SONORE</button>
    </div>
</nav>
