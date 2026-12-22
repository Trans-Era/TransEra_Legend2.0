@props(['cars'])

{{-- Accueil : voiture à gauche (alternance toutes les 10 s), texte à droite --}}
<div class="tel-wrap">
    <div class="tel-status">
        <span><span style="color: var(--tel-amber)">●</span> STATUT : PAUSE — ENTRETIEN &amp; RENOUVELLEMENT DE LA FLOTTE</span>
        <span>NANCY · METZ · THIONVILLE · STRASBOURG · LUXEMBOURG</span>
    </div>

    <header class="tel-hero">
        <div class="tel-hero-car" id="tel-hero-car">
            @foreach ($cars as $i => $car)
                <figure @class(['on' => $i === 0])>
                    <img src="{{ asset($car->card_thumbnail) }}" alt="{{ $car->brand->name }} {{ $car->name }}" width="720" height="405" @if ($i > 0) loading="lazy" @endif>
                    <figcaption>
                        <span><span class="tel-red">[ {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} ]</span> {{ mb_strtoupper($car->brand->name . ' ' . $car->name) }} — {{ $car->power }} CH</span>
                        @if ($cars->count() > 1)
                            <span class="tel-pips" aria-hidden="true">
                                @foreach ($cars as $j => $_)
                                    <i @class(['on' => $j === $i])></i>
                                @endforeach
                            </span>
                        @endif
                    </figcaption>
                </figure>
            @endforeach
        </div>

        <div class="tel-hero-text">
            <span class="tel-tag">[ LOCATION DE VOITURES AMÉRICAINES ]</span>
            <h1><small>Mustang :</small>Louez votre<br><span class="tel-red">rêve américain</span></h1>
            <p class="tel-lead">Trans Era Legend : votre partenaire pour des sensations inégalées au volant d'une américaine sportive ou luxueuse comme une Mustang ! Luxembourg, Metz, Nancy ou Strasbourg, aucune limite n'est impossible.</p>
            <div class="tel-btns">
                <a href="{{ route('cars.index') }}" class="tel-btn fill">VOIR LA FLOTTE ▸</a>
                <a href="{{ route('contact.index') }}" class="tel-btn ghost">NOUS CONTACTER</a>
            </div>
        </div>
    </header>
</div>
