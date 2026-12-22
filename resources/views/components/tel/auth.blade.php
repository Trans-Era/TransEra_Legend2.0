{{--
  Page complète Connexion / Inscription (ou « bientôt disponible » : mode="soon"), sans la navigation ni la vidéo du site :
  en fond, la scène de l'écran de chargement (la Mustang qui roule sous les lampadaires).
  Les phares s'allument pendant la saisie, la voiture accélère à la validation et
  clignote en rouge en cas d'erreur. Comportement : initAuth() dans resources/js/tel.js.
--}}
@props(['mode' => 'login'])

@php
    $soundIcon = '<svg class="tel-wave" width="26" height="14" viewBox="0 0 52 14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><path d="M0 7 Q 6.5 0 13 7 T 26 7 T 39 7 T 52 7 T 65 7 T 78 7"/></svg>';
@endphp

<!DOCTYPE html>
<html lang="fr" class="dark tel-no-intro" x-data="layout()">
    <x-layouts.head />
    <body @class(['tel tel-ready tel-authpage', 'is-soon' => $mode === 'soon']) @if ($mode !== 'soon') data-tel-auth @endif @if ($errors->any()) data-error @endif>
        <div class="tel-auth-bg" aria-hidden="true">
            <div class="tel-auth-road">
                <div class="tel-auth-carbox">
                    <x-tel.city />
                    <x-tel.lamps />
                    <p class="tel-title">TRANS ERA LEGEND</p>
                    <x-tel.car p="tel-au" />
                    {{-- Sous la scène, hors flux : les lampadaires restent calés sur la route --}}
                    <div class="tel-auth-dash">
                        <div class="tel-auth-hud">
                            <span>[ ACCÈS PILOTE ]</span>
                            <span data-tel-auth-status>{{ $mode === 'soon' ? 'EN PRÉPARATION' : 'MOTEUR : COUPÉ' }}</span>
                        </div>
                        <div class="tel-auth-gauge"><i></i></div>
                    </div>
                </div>
            </div>
        </div>

        <header class="tel-auth-top">
            <a href="{{ url('/') }}" class="tel-logo">TRANS<span class="tel-red">_</span>ERA <span>LEGEND</span></a>
            <div class="tel-auth-actions">
                <a href="{{ url('/') }}" class="tel-auth-back">◂ RETOUR AU SITE</a>
                <button type="button" class="tel-iconbtn" id="tel-sound" data-tel-sound aria-pressed="false" aria-label="Activer l'ambiance sonore">{!! $soundIcon !!}</button>
            </div>
        </header>

        <main class="tel-auth">
            <div class="tel-panel tel-corners tel-auth-panel">
                @if ($mode === 'soon')
                    <p class="tel-soon-tab">[ ESPACE CLIENT ] <span>BIENTÔT DISPONIBLE</span></p>
                @else
                <nav class="tel-auth-tabs" aria-label="Espace client">
                    <a href="{{ route('login') }}" @class(['is-on' => $mode === 'login']) @if ($mode === 'login') aria-current="page" @endif>01 CONNEXION</a>
                    <a href="{{ route('register') }}" @class(['is-on' => $mode === 'register']) @if ($mode === 'register') aria-current="page" @endif>02 INSCRIPTION</a>
                </nav>
                @endif

                @if (session('status'))
                    <p class="tel-auth-msg ok" role="status">// {{ session('status') }}</p>
                @endif

                {{ $slot }}
            </div>
        </main>
    </body>
</html>
