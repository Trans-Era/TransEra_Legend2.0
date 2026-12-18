{{--
  Carrousel des avis Google (données : App\Services\GoogleReviews).
  N'est rendu que s'il y a des avis à afficher (voir le composant PHP).
--}}
@php
    $reviews = $google['reviews'];
    $shouldLoop = count($reviews) > 3;
@endphp

<section id="avis" aria-labelledby="reviews-title" class="w-full py-12 px-4 bg-white dark:bg-muted-900 overflow-hidden">
  <div
    class="w-full max-w-6xl mx-auto"
    x-data="{ swiper: null }"
    x-init="swiper = new Swiper($refs.container, {
      loop: {{ $shouldLoop ? 'true' : 'false' }},
      spaceBetween: 24,
      slidesPerView: 1,
      autoplay: { delay: 6000, disableOnInteraction: true, pauseOnMouseEnter: true },
      a11y: { prevSlideMessage: 'Avis précédent', nextSlideMessage: 'Avis suivant' },
      breakpoints: { 768: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } },
    })"
  >
    <!--Section title-->
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 pb-8">
      <div class="space-y-3">
        <span class="inline-block font-sans text-xs py-1.5 px-3 rounded-full bg-primary-100 text-primary-500 dark:bg-primary-500 dark:text-white">
          Avis clients
        </span>
        <h2 id="reviews-title" class="font-heading font-light text-4xl md:text-5xl text-muted-800 dark:text-white">
          Ils nous ont fait confiance
        </h2>

        @if ($google['rating'])
          <div class="flex flex-wrap items-center gap-3 font-sans text-muted-500 dark:text-muted-400">
            <span class="text-2xl font-semibold text-muted-800 dark:text-white">{{ number_format($google['rating'], 1, ',', ' ') }}</span>
            <x-home.stars :rating="$google['rating']" size="w-5 h-5" />
            <span class="text-sm">
              {{ $google['count'] }} avis sur
              @if ($google['url'])
                <a href="{{ $google['url'] }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-primary-500">Google</a>
              @else
                Google
              @endif
            </span>
          </div>
        @endif
      </div>

      <div class="hidden md:flex gap-2">
        <button type="button" @click="swiper.slidePrev()" aria-label="Avis précédent" class="w-12 h-12 flex items-center justify-center border-2 border-muted-200 dark:border-muted-700 text-muted-800 dark:text-muted-100 hover:border-primary-500 hover:text-primary-500 transition-colors duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </button>
        <button type="button" @click="swiper.slideNext()" aria-label="Avis suivant" class="w-12 h-12 flex items-center justify-center border-2 border-muted-200 dark:border-muted-700 text-muted-800 dark:text-muted-100 hover:border-primary-500 hover:text-primary-500 transition-colors duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </button>
      </div>
    </div>

    <!--Slider-->
    <div class="swiper" x-ref="container">
      <div class="swiper-wrapper">
        @foreach ($reviews as $review)
          <article class="swiper-slide !h-auto">
            <div class="h-full flex flex-col p-6 bg-muted-50 dark:bg-muted-800 border border-muted-200 dark:border-muted-700">
              <div class="flex items-center gap-3 mb-4">
                @if ($review['photo'])
                  <img src="{{ $review['photo'] }}" alt="" class="w-11 h-11 rounded-full object-cover" width="44" height="44" loading="lazy" referrerpolicy="no-referrer" />
                @else
                  <span class="w-11 h-11 rounded-full flex items-center justify-center bg-primary-100 text-primary-500 dark:bg-primary-500/20 font-sans font-semibold" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($review['author'], 0, 1)) }}
                  </span>
                @endif
                <div class="min-w-0">
                  @if ($review['author_url'])
                    <a href="{{ $review['author_url'] }}" target="_blank" rel="noopener noreferrer" class="block font-sans font-medium text-muted-800 dark:text-muted-100 truncate hover:text-primary-500">{{ $review['author'] }}</a>
                  @else
                    <span class="block font-sans font-medium text-muted-800 dark:text-muted-100 truncate">{{ $review['author'] }}</span>
                  @endif
                  @if ($review['when'])
                    <span class="block font-sans text-xs text-muted-400">{{ $review['when'] }}</span>
                  @endif
                </div>
              </div>

              <x-home.stars :rating="$review['rating']" class="mb-3" />

              <p class="font-sans text-sm text-muted-600 dark:text-muted-300 leading-relaxed line-clamp-6 flex-grow">{{ $review['text'] }}</p>

              @if ($review['url'])
                <a href="{{ $review['url'] }}" target="_blank" rel="noopener noreferrer" class="mt-4 font-sans text-xs text-muted-400 hover:text-primary-500">
                  Lire l'avis sur Google
                </a>
              @endif
            </div>
          </article>
        @endforeach
      </div>
    </div>

    <p class="mt-6 font-sans text-xs text-muted-400">
      Avis publiés sur Google
      @if ($google['url'])
        · <a href="{{ $google['url'] }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-primary-500">Voir tous les avis</a>
      @endif
    </p>
  </div>
</section>
