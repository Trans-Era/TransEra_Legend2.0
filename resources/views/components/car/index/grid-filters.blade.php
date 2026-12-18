@props(['types'])

<div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filtrer par type de véhicule">
  @foreach ([(object) ['slug' => 'all', 'name' => 'Tous les types'], ...$types] as $type)
    <button
      type="button"
      class="px-4 py-2 text-sm font-sans border transition-colors duration-300"
      :class="activeType === '{{ $type->slug }}'
        ? 'bg-primary-500 border-primary-500 text-white'
        : 'bg-white dark:bg-muted-800 border-muted-200 dark:border-muted-700 text-muted-700 dark:text-muted-200 hover:border-primary-500'"
      :aria-pressed="(activeType === '{{ $type->slug }}').toString()"
      @click="activeType = '{{ $type->slug }}'"
    >
      {{ $type->name }}
    </button>
  @endforeach
</div>
