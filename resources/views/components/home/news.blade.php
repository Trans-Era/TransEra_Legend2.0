{{--
  Section "Actualités" de l'accueil.
  Pour la retirer : supprimer <x-home.news /> dans resources/views/home/index.blade.php.
--}}
<section id="actualites" aria-labelledby="news-title" class="w-full py-12 px-4 bg-white dark:bg-muted-900">
  <div class="w-full max-w-4xl mx-auto">
    <!--Section title-->
    <div class="text-center space-y-4 pb-8">
      <span class="inline-block font-sans text-xs py-1.5 px-3 m-1 rounded-full bg-primary-100 text-primary-500 dark:bg-primary-500 dark:text-white">
        Actualités
      </span>
      <h2 id="news-title" class="font-heading font-light text-4xl md:text-5xl text-muted-800 dark:text-white">
        Les dernières nouvelles
      </h2>
    </div>

    <!--News card-->
    <article class="relative flex flex-col md:flex-row gap-6 p-6 md:p-8 bg-muted-50 dark:bg-muted-800 border border-muted-200 dark:border-muted-700 border-l-4 border-l-primary-500 dark:border-l-primary-500">
      <div class="flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-full bg-primary-100 text-primary-500 dark:bg-primary-500/20">
        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" viewBox="0 0 24 24" class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
        </svg>
      </div>

      <div class="space-y-3">
        <div class="flex flex-wrap items-center gap-3">
          <span class="inline-flex items-center gap-1.5 font-sans text-xs font-medium py-1 px-2.5 rounded-full bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400">
            <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
            Activité suspendue
          </span>
          <time datetime="2026-12-13" class="font-sans text-sm text-muted-400">13 décembre 2026</time>
        </div>

        <h3 class="font-heading font-semibold text-xl text-muted-800 dark:text-white">
          Pause temporaire de nos locations
        </h3>

        <p class="font-sans text-muted-600 dark:text-muted-300 leading-relaxed">
          Nos activités sont pour l'instant à l'arrêt : nous profitons de cette période pour assurer
          l'entretien de nos véhicules et renouveler notre flotte. Les réservations reprendront
          dès que nos voitures seront à nouveau prêtes à prendre la route.
        </p>

        <p class="font-sans text-muted-600 dark:text-muted-300 leading-relaxed">
          Merci pour votre patience et votre fidélité. Une question ? N'hésitez pas à nous écrire.
        </p>

        <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 font-sans text-sm font-medium text-primary-500 hover:text-primary-600 transition-colors duration-300">
          Nous contacter
          <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </div>
    </article>
  </div>
</section>
