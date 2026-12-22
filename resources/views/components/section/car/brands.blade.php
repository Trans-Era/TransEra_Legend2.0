{{-- Accueil : nos marques --}}
<section id="marques" aria-labelledby="brands-title" class="tel-wrap tel-block">
    <div class="tel-head">
        <div><span class="tel-tag">[ NOS MARQUES ]</span><h2 id="brands-title">Nos marques</h2></div>
        <p class="tel-lead" style="max-width: 480px">Nous travaillons avec des marques exclusives Américaine qui reflète le sport ou le luxe afin de cibler une clientèle haut de gamme. Voici quelques-unes d'entre elles :</p>
    </div>
    <div class="tel-brands">
        @foreach ($brands as $brand)
            <a href="{{ route('cars.index', ['brand' => $brand->slug]) }}" class="tel-panel tel-brand">
                <img src="{{ asset($brand->icon) }}" alt="" width="56" height="56" loading="lazy">
                <div>
                    <h3>{{ $brand->name }}</h3>
                    @if ($brand->year)
                        <span>DEPUIS {{ $brand->year }}</span>
                    @endif
                </div>
            </a>
        @endforeach
    </div>
</section>
