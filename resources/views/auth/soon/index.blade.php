@section('meta_title', 'Espace client bientôt disponible')
@section('meta_description', "L'espace client Trans Era Legend arrive bientôt : suivi de vos réservations, dossier en ligne et informations enregistrées.")
@section('meta_robots', 'noindex, follow')

<x-tel.auth mode="soon">
    <header class="tel-auth-head">
        <h1>Bientôt sur <span class="tel-red">la&nbsp;route&nbsp;!</span></h1>
        <p>Nous préparons votre espace client. De nouvelles fonctionnalités arrivent prochainement :</p>
    </header>

    <ul class="tel-soon">
        <li><span>01</span><div><strong>Vos réservations</strong>Retrouvez vos locations et leurs dates en un coup d'œil.</div></li>
        <li><span>02</span><div><strong>Votre dossier en ligne</strong>Suivez les pièces à fournir pour prendre le volant.</div></li>
        <li><span>03</span><div><strong>Vos informations</strong>Enregistrées une fois pour toutes, pour réserver plus vite.</div></li>
    </ul>

    <div class="tel-soon-cta">
        <p>En attendant, la location continue : choisissez votre voiture et écrivez-nous.</p>
        <a href="{{ route('cars.index') }}" class="tel-btn fill">VOIR LA FLOTTE ▸</a>
        <a href="{{ route('contact.index') }}" class="tel-btn ghost">NOUS CONTACTER</a>
    </div>
</x-tel.auth>
