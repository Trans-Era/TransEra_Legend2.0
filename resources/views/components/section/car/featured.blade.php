{{-- Accueil : la flotte (3 derniers véhicules), avec leur description pour le référencement --}}
<section id="flotte" aria-labelledby="fleet-title" class="tel-wrap tel-block">
    <div class="tel-head">
        <div><span class="tel-tag">[ NOTRE FLOTTE ]</span><h2 id="fleet-title">Les disponibles</h2></div>
        <p class="tel-lead" style="max-width: 480px">Ici, découvrez nos véhicules exclusifs tels que la Mustang ou une Corvette à la location. Pas besoin de chercher bien loin pour l'excellence avec Trans Era Legend.</p>
    </div>

    <div class="tel-cars">
        @foreach ($cars as $i => $car)
            <article class="tel-panel tel-car">
                <div class="tel-row">
                    <span class="tel-mono tel-red" style="font-size: 12px">[ {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} ] {{ mb_strtoupper($car->modele->name) }} · {{ mb_strtoupper($car->type->name) }}</span>
                    <span class="tel-price">{{ number_format($car->price, 0, ',', ' ') }} € <small>/ jour</small></span>
                </div>
                <a href="{{ route('cars.show', $car->slug) }}" tabindex="-1" aria-hidden="true">
                    <img src="{{ asset($car->card_thumbnail) }}" alt="" width="720" height="405" loading="lazy">
                </a>
                <h3><a href="{{ route('cars.show', $car->slug) }}">{{ $car->name }}</a></h3>
                @if ($car->description)
                    <p class="tel-desc">{{ $car->description }}</p>
                @endif
                <div class="tel-specs">
                    <div><span>0–100</span><span>{{ number_format((float) $car->timeAcc, 2, ',', ' ') }} <span class="tel-unit">s</span></span></div>
                    <div><span>COUPLE</span><span>{{ $car->couple }} <span class="tel-unit">Nm</span></span></div>
                    <div><span>PUISSANCE</span><span>{{ $car->power }} <span class="tel-unit">ch</span></span></div>
                </div>
                <a href="{{ route('cars.show', $car->slug) }}" class="tel-btn ghost">VOIR LA FICHE ▸</a>
            </article>
        @endforeach
    </div>

    <div class="tel-center">
        <a href="{{ route('cars.index') }}" class="tel-btn fill">VOIR L'INVENTAIRE ▸</a>
    </div>
</section>
