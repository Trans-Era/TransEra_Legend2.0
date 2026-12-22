{{--
  Section "Actualités" de l'accueil.
  Pour la retirer : supprimer <x-home.news /> dans resources/views/home/index.blade.php.
--}}
<section id="actualites" aria-labelledby="news-title" class="tel-wrap" style="padding-bottom: 40px">
    <div class="tel-head">
        <div><span class="tel-tag">[ ACTUALITÉS ]</span><h2 id="news-title">Les dernières nouvelles</h2></div>
    </div>
    <div class="tel-panel tel-corners tel-news">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--tel-red)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
        <div>
            <span class="tel-pill">● ACTIVITÉ SUSPENDUE — <time datetime="2026-12-13">13 DÉC. 2026</time></span>
            <h3>Pause temporaire de nos locations</h3>
            <p>Nos activités sont pour l'instant à l'arrêt : nous profitons de cette période pour assurer l'entretien de nos véhicules et renouveler notre flotte. Les réservations reprendront dès que nos voitures seront à nouveau prêtes à prendre la route.</p>
            <p>Merci pour votre patience et votre fidélité. Une question ? N'hésitez pas à nous écrire.</p>
            <a href="{{ route('contact.index') }}">NOUS CONTACTER ▸</a>
        </div>
    </div>
</section>
