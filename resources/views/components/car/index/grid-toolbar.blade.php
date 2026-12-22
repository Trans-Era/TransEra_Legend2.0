@props(['brands'])

{{-- Filtre par marque --}}
<div class="tel-filterbar" role="group" aria-label="Filtrer par marque">
    <button type="button" class="tel-filter tel-filter--brand" :class="activeBrand === 'all' && 'on'"
            :aria-pressed="(activeBrand === 'all').toString()" @click="activeBrand = 'all', resetScroll()">
        <img src="{{ asset('img/logo/all.webp') }}" alt="" width="32" height="32"> TOUTES
    </button>
    @foreach ($brands as $brand)
        <button type="button" class="tel-filter tel-filter--brand" :class="activeBrand === '{{ $brand->slug }}' && 'on'"
                :aria-pressed="(activeBrand === '{{ $brand->slug }}').toString()" @click="activeBrand = '{{ $brand->slug }}', resetScroll()">
            <img src="{{ asset($brand->icon) }}" alt="" width="32" height="32"> {{ mb_strtoupper($brand->name) }}
        </button>
    @endforeach
</div>
