<section x-data="inventory(@js($cars->map(fn ($car) => ['brand' => $car->brand->slug, 'type' => $car->type->slug])->values()))" class="tel-wrap" style="padding-bottom: 90px">
    {{-- Filtres : marques puis types --}}
    <x-car.index.grid-toolbar :brands="$brands" />
    <x-car.index.grid-filters :types="$types" />

    <x-car.index.grid-content :cars="$cars" :types="$types" />

    {{-- Aucun résultat --}}
    <div x-show="visibleCount === 0" x-cloak class="tel-panel" style="padding: 48px; text-align: center">
        <p class="tel-lead" style="margin: 0 auto 20px">Aucun véhicule ne correspond à ces filtres pour le moment.</p>
        <button type="button" @click="resetFilters()" class="tel-btn fill">VOIR TOUTE LA FLOTTE</button>
    </div>
</section>
