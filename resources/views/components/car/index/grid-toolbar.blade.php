<div
  class="
    sticky
    top-20
    w-full
    flex
    bg-white
    dark:bg-muted-800
    border border-muted-200
    dark:border-muted-700
    rounded
    divide-x divide-muted-200
    dark:divide-muted-700
    shadow-xl shadow-muted-300/30
    dark:shadow-muted-900/30
    overflow-x-auto
    z-30
  "
>
  <button
    type="button"
    class="
      group
      flex-1 flex
      items-center
      gap-2
      px-5
      py-3
      whitespace-nowrap
      font-sans
      text-muted-800
      dark:text-muted-100
      hover:bg-muted-50
      dark:hover:bg-muted-700
      transition-colors
      duration-300
    "
    :class="activeBrand === 'all' ? 'bg-muted-50 dark:bg-muted-700' : ''"
    :aria-pressed="(activeBrand === 'all').toString()"
    @click="activeBrand = 'all', resetScroll()"
  >
    <span
      class="block h-10 w-10 group-hover:text-primary-500"
      :class="activeBrand === 'all' ? 'text-primary-500' : ''"
    >
      <img src="{{ asset('img/logo/all.webp') }}" alt="" />
    </span>
    <span>Toutes</span>
  </button>
  @foreach ($brands as $brand)
  <button
    type="button"
    class="
      group
      flex-1 flex
      items-center
      gap-2
      px-5
      py-3
      whitespace-nowrap
      font-sans
      text-muted-800
      dark:text-muted-100
      hover:bg-muted-50
      dark:hover:bg-muted-700
      transition-colors
      duration-300
    "
    :class="activeBrand === '{{ $brand->slug }}' ? 'bg-muted-50 dark:bg-muted-700' : ''"
    :aria-pressed="(activeBrand === '{{ $brand->slug }}').toString()"
    @click="activeBrand = '{{ $brand->slug }}', resetScroll()"
  >
    <span
      class="block h-10 w-10 group-hover:text-primary-500"
      :class="activeBrand === '{{ $brand->slug }}' ? 'text-primary-500' : ''"
    >
      <img src="{{ asset($brand->icon) }}" alt="" />
    </span>
    <span>{{ $brand->name }}</span>
  </button>
  @endforeach
</div>
