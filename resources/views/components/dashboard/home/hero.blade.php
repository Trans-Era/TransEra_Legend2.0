{{-- Tableau de bord : en-tête pilote, réservations, offres du moment --}}
@props(['lastReservation' => null, 'penultimateReservation' => null])

@php
    $user = auth()->user();
    $count = $user->reservations()->count();
    $first = $user->name ? explode(' ', trim($user->name))[0] : null;
@endphp

<header class="tel-dash-head">
    <span class="tel-tag">[ TABLEAU DE BORD ]</span>
    <h1>Bonjour{{ $first ? ',' : '' }} <span class="tel-red">{{ $first ?: 'pilote' }}</span></h1>
    <dl class="tel-dash-stats">
        <div><dt>RÉSERVATIONS</dt><dd>{{ str_pad($count, 2, '0', STR_PAD_LEFT) }}</dd></div>
        <div><dt>MEMBRE DEPUIS</dt><dd>{{ $user->created_at?->locale('fr')->translatedFormat('M Y') ?? '—' }}</dd></div>
        <div><dt>STATUT</dt><dd class="tel-red">ACTIF</dd></div>
    </dl>
</header>

<div class="tel-dash-grid">
    <div class="tel-dash-col">
        @if ($lastReservation)
            <x-dashboard.home.reservation :reservation="$lastReservation" title="Votre réservation" num="01" />
        @else
            <article class="tel-panel tel-corners tel-dash-empty">
                <span class="tel-mono tel-red">[ 01 ] VOTRE RÉSERVATION</span>
                <h3>Aucune réservation trouvée</h3>
                <p>Vous n'avez pas encore de réservation. Pourquoi ne pas en créer une ?</p>
                <a href="{{ url('/cars') }}" class="tel-btn fill">CONSULTER LA FLOTTE ▸</a>
            </article>
        @endif

        @if ($penultimateReservation)
            <x-dashboard.home.reservation :reservation="$penultimateReservation" title="Votre avant-dernière réservation" num="02" />
        @else
            <article class="tel-panel tel-dash-empty is-small">
                <span class="tel-mono tel-red">[ 02 ] HISTORIQUE</span>
                <h3>Aucune avant-dernière réservation trouvée</h3>
                <p>Vous n'avez pas encore assez de réservations pour afficher une avant-dernière réservation.</p>
                <a href="{{ url('/cars') }}" class="tel-btn ghost">CONSULTER LA FLOTTE ▸</a>
            </article>
        @endif
    </div>

    <div class="tel-dash-col">
        <article class="tel-panel tel-dash-offer">
            <div class="tel-dash-offer-head">
                <div>
                    <span class="tel-mono tel-red">[ 03 ] PROMO DU JOUR</span>
                    <h3>Promotion's name</h3>
                    <p class="tel-dash-sub">Des promotions qui sont temporaires</p>
                </div>
                <strong class="tel-dash-big">-50%</strong>
            </div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Si longus, levis dictata sunt. Idem iste, inquam, de voluptate quid sentit? Quis est, qui non oderit</p>
            <a href="#" class="tel-btn ghost">J'EN PROFITE ▸</a>
        </article>

        <article class="tel-panel tel-dash-offer">
            <div class="tel-dash-offer-head">
                <div>
                    <span class="tel-mono tel-red">[ 04 ] CONCOURS</span>
                    <h3>Edition N°XX</h3>
                    <p class="tel-dash-sub">Condition et cadeaux</p>
                </div>
                <strong class="tel-dash-big">1000<small>PARTICIPANTS</small></strong>
            </div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Si longus, levis dictata sunt. Idem iste, inquam, de voluptate quid sentit? Quis est, qui non oderit</p>
            <a href="#" class="tel-btn ghost">JE VEUX PARTICIPER ▸</a>
        </article>
    </div>
</div>
