@props(['cars', 'types'])

<div class="tel-cars">
    @foreach ($cars as $i => $car)
        <article class="tel-panel tel-car" x-show="matches('{{ $car->brand->slug }}', '{{ $car->type->slug }}')">
            <div class="tel-row">
                <span class="tel-mono tel-red" style="font-size: 12px; display: flex; align-items: center; gap: 10px">
                    <img src="{{ asset($car->brand->icon) }}" alt="" width="28" height="28" style="width: 28px; height: 28px; aspect-ratio: auto">
                    {{ mb_strtoupper($car->brand->name . ' ' . $car->modele->name) }} · {{ mb_strtoupper($car->type->name) }}
                </span>
                <span class="tel-price">{{ number_format($car->price, 0, ',', ' ') }} € <small>/ jour</small></span>
            </div>
            <a href="{{ route('cars.show', $car->slug) }}" tabindex="-1" aria-hidden="true">
                <img src="{{ asset($car->card_thumbnail) }}" alt="" width="720" height="405" loading="lazy" decoding="async">
            </a>
            <h3><a href="{{ route('cars.show', $car->slug) }}">{{ $car->name }}</a></h3>
            <ul class="tel-infos">
                @foreach (['info1', 'info2', 'info3', 'info4'] as $info)
                    @if ($value = $car->getDescriptionValue($info))
                        <li>{{ $value }}</li>
                    @endif
                @endforeach
            </ul>
            <div class="tel-specs">
                <div><span>0–100 KM/H</span><span>{{ number_format((float) $car->timeAcc, 2, ',', ' ') }} <span class="tel-unit">s</span></span></div>
                <div><span>COUPLE</span><span>{{ $car->couple }} <span class="tel-unit">Nm</span></span></div>
                <div><span>PUISSANCE</span><span>{{ $car->power }} <span class="tel-unit">ch</span></span></div>
            </div>
            <a href="{{ route('cars.show', $car->slug) }}" class="tel-btn ghost">VOIR LA FICHE ▸</a>
        </article>
    @endforeach
</div>
