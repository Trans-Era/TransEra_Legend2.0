@props(['types'])

{{-- Filtre par type de véhicule --}}
<div class="tel-filterbar tel-filterbar--types" role="group" aria-label="Filtrer par type de véhicule">
    @foreach ([(object) ['slug' => 'all', 'name' => 'Tous les types'], ...$types] as $type)
        <button type="button" class="tel-filter" :class="activeType === '{{ $type->slug }}' && 'on'"
                :aria-pressed="(activeType === '{{ $type->slug }}').toString()" @click="activeType = '{{ $type->slug }}'">
            {{ mb_strtoupper($type->name) }}
        </button>
    @endforeach
</div>
