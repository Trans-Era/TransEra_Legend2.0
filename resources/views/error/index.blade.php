<x-app-layout>
    @section('meta_title', 'Désolé, cette page n\'existe pas.')
    @section('meta_description', 'Location de vehicule américaine. Notre flotte contient des Mustang, Corvette et Pontiac. Disponible à Metz, Thionville, Nancy, Strasbourg et au Luxembourg')

    <div class="tel-wrap tel-error">
        <span class="tel-tag">[ ERREUR 404 // SIGNAL PERDU ]</span>
        <p class="tel-error-code" aria-hidden="true">404</p>
        <h1>Nous n’avons pas trouvé cette page</h1>
        <p class="tel-lead">Désolé, il semble que cette page n'existe pas ou soit en cours de maintenance. Si vous rencontrez à nouveau ce problème, veuillez contacter un administrateur du site.</p>
        <div class="tel-btns">
            <a href="{{ url('/') }}" class="tel-btn fill">RETOUR À L'ACCUEIL ▸</a>
            <a href="{{ route('cars.index') }}" class="tel-btn ghost">VOIR LA FLOTTE</a>
        </div>
    </div>
</x-app-layout>
