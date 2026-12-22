{{--
  Carrousel des avis Google (données : App\Services\GoogleReviews).
  N'est rendu que s'il y a des avis à afficher (voir le composant PHP).
--}}
@php
    $reviews = $google['reviews'];
    $shouldLoop = count($reviews) > 3;
@endphp

<section id="avis" aria-labelledby="reviews-title" class="tel-wrap tel-block">
    <div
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
        <div class="tel-head">
            <div>
                <span class="tel-tag">[ AVIS CLIENTS ]</span>
                <h2 id="reviews-title">Ils nous ont fait confiance</h2>
                @if ($google['rating'])
                    <div class="tel-rating" style="margin-top: 12px">
                        <strong>{{ number_format($google['rating'], 1, ',', ' ') }}</strong>
                        <x-home.stars :rating="$google['rating']" size="w-5 h-5" />
                        <span>
                            {{ $google['count'] }} avis sur
                            @if ($google['url'])
                                <a href="{{ $google['url'] }}" target="_blank" rel="noopener noreferrer">Google</a>
                            @else
                                Google
                            @endif
                        </span>
                    </div>
                @endif
            </div>
            <div class="tel-arrows">
                <button type="button" @click="swiper.slidePrev()" aria-label="Avis précédent">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" @click="swiper.slideNext()" aria-label="Avis suivant">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <div class="swiper" x-ref="container">
            <div class="swiper-wrapper">
                @foreach ($reviews as $review)
                    <article class="swiper-slide !h-auto">
                        <div class="tel-panel tel-review">
                            <div class="tel-who">
                                @if ($review['photo'])
                                    <img src="{{ $review['photo'] }}" alt="" class="tel-avatar" width="40" height="40" loading="lazy" referrerpolicy="no-referrer" />
                                @else
                                    <span class="tel-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($review['author'], 0, 1)) }}</span>
                                @endif
                                <div class="tel-meta">
                                    @if ($review['author_url'])
                                        <a href="{{ $review['author_url'] }}" target="_blank" rel="noopener noreferrer" style="color: #fff">{{ $review['author'] }}</a>
                                    @else
                                        <span style="color: #fff">{{ $review['author'] }}</span>
                                    @endif
                                    @if ($review['when'])
                                        <br>{{ $review['when'] }}
                                    @endif
                                </div>
                            </div>
                            <x-home.stars :rating="$review['rating']" />
                            <p>{{ $review['text'] }}</p>
                            @if ($review['url'])
                                <a href="{{ $review['url'] }}" target="_blank" rel="noopener noreferrer" class="tel-read">LIRE L'AVIS SUR GOOGLE ▸</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <p class="tel-note">
            Avis publiés sur Google
            @if ($google['url'])
                · <a href="{{ $google['url'] }}" target="_blank" rel="noopener noreferrer">Voir tous les avis</a>
            @endif
        </p>
    </div>
</section>
