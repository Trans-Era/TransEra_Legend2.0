{{-- Carte d'une réservation (tableau de bord) : la voiture, les dates et les pièces du dossier --}}
@props(['reservation', 'title', 'num'])

@php
    $car = $reservation->car;
    $start = \Illuminate\Support\Carbon::parse($reservation->start_date);
    $end = \Illuminate\Support\Carbon::parse($reservation->end_date);
    $docs = ["Carte d'identité", 'Permis', 'Justificatif de domicile', 'Acompte'];
@endphp

<article class="tel-panel tel-corners tel-resa">
    <div class="tel-resa-media">
        @if ($car)
            <img src="{{ asset($car->card_thumbnail) }}" alt="{{ $car->name }}" width="720" height="405" loading="lazy">
        @endif
    </div>
    <div class="tel-resa-body">
        <div class="tel-resa-head">
            <span class="tel-mono tel-red">[ {{ $num }} ] {{ mb_strtoupper($title) }}</span>
            <span class="tel-resa-state">EN PRÉPARATION</span>
        </div>
        <h3>{{ $car?->name ?? 'Véhicule' }}</h3>
        <p class="tel-resa-dates"><span>DU</span> {{ $start->locale('fr')->translatedFormat('d M Y') }} <span>AU</span> {{ $end->locale('fr')->translatedFormat('d M Y') }}</p>
        <ul class="tel-resa-docs" aria-label="Pièces du dossier">
            @foreach ($docs as $doc)
                <li><span aria-hidden="true">✓</span> {{ $doc }}</li>
            @endforeach
        </ul>
        @if ($car)
            <a href="{{ route('cars.show', $car->slug) }}" class="tel-dash-link">Voir le véhicule ▸</a>
        @endif
    </div>
</article>
