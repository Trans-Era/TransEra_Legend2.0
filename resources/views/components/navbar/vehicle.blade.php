@props(['car'])

{{-- Fiche véhicule : barre secondaire collée sous la navigation principale --}}
<div class="tel-subnav">
    <div class="tel-wrap">
        <div class="tel-subnav-car">
            <img src="{{ asset($car->brand->icon) }}" alt="" width="32" height="32">
            <span>{{ mb_strtoupper($car->brand->name) }}</span>
        </div>
        <div class="tel-subnav-links">
            @foreach (['overview' => 'Aperçu', 'design' => 'Design', 'interior' => 'Intérieur'] as $id => $label)
                <a href="#vehicle-{{ $id }}" class="scroll-link" :class="activeSection === '{{ $id }}' && 'on'" @click="activeSection = '{{ $id }}'">{{ mb_strtoupper($label) }}</a>
            @endforeach
        </div>
        <div class="tel-subnav-cta">
            <span class="tel-subnav-price"><small>À PARTIR DE</small>{{ number_format($car->price, 0, ',', ' ') }} € / jour</span>
            <a href="{{ route('contact.index') }}" class="tel-btn fill" style="height: 44px">NOUS CONTACTER</a>
            <a href="{{ route('cars.index') }}" class="tel-iconbtn" aria-label="Retour à la flotte">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            </a>
        </div>
    </div>
</div>
