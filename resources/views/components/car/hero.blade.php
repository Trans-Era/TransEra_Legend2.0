@props(['car', 'descriptions', 'photos'])

{{-- Fiche véhicule : la voiture dans son tunnel de néons (mouvement à la souris : initTunnel dans tel.js) --}}
<section id="vehicle-overview" class="tel-stage" data-tel-stage>
    <x-tel.tunnel />

    <div class="tel-stage-car">
        <img src="{{ asset($car->card_thumbnail) }}" alt="{{ $car->name }}" width="720" height="405" fetchpriority="high">
    </div>

    <div class="tel-wrap tel-stage-in">
        <div class="tel-stage-text">
            <span class="tel-tag">[ {{ mb_strtoupper($car->brand->name) }} ]</span>
            <h1>{{ $car->modele->name }}</h1>
            <p class="tel-stage-type">{{ $car->type->name }}</p>
            <p class="tel-stage-desc">{{ $car->description }}</p>
            <ul class="tel-stage-infos">
                @foreach (['info1', 'info2', 'info3', 'info4'] as $info)
                    @if (! empty($descriptions[$info]))
                        <li>{{ $descriptions[$info] }}</li>
                    @endif
                @endforeach
            </ul>
        </div>

        <div class="tel-stage-bar">
            <dl>
                <div><dt>Puissance</dt><dd>{{ $car->power }} <small>chv</small></dd></div>
                <div><dt>Couple</dt><dd>{{ $car->couple }} <small>nm</small></dd></div>
                <div><dt>0 à 100 km/h</dt><dd>{{ $car->timeAcc }} <small>s</small></dd></div>
                <div><dt>prix/jour</dt><dd class="tel-red">{{ number_format($car->price, 0, ',', ' ') }} <small>€</small></dd></div>
            </dl>
            <a href="#vehicle-design" class="scroll-link tel-btn ghost">Cliquez pour plus d'infos !</a>
        </div>
    </div>
</section>
