@section('meta_title', 'Connexion - Historique location Mustang')
@section('meta_description', 'En vous connectant, vous bénéficiez de fonctionnalités telles qu un historique avec des factures, ainsi que des réductions via notre système de réduction.')
@section('meta_robots', 'noindex, follow')

<x-tel.auth mode="login">
    <header class="tel-auth-head">
        <h1>Ah, vous <span class="tel-red">revoilà !</span></h1>
        <p>Heureux de vous revoir. Connectez-vous pour retrouver vos locations.</p>
    </header>

    <form class="tel-form tel-auth-form" action="{{ route('login.store') }}" method="POST" novalidate data-tel-ajax>
        @csrf

        <label for="email">IDENTIFIANT // ADRESSE MAIL</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="vous@exemple.fr"
            autocomplete="username" maxlength="255" required autofocus
            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror />
        @error('email')
            <p id="email-error" class="tel-auth-msg" role="alert">ERREUR // {{ $message }}</p>
        @enderror

        <label for="password">CODE D'ACCÈS // MOT DE PASSE</label>
        <div class="tel-auth-pass">
            <input id="password" type="password" name="password" placeholder="••••••••"
                autocomplete="current-password" required
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror />
            <button type="button" data-tel-reveal="password" aria-label="Afficher le mot de passe" aria-pressed="false">VOIR</button>
        </div>
        @error('password')
            <p id="password-error" class="tel-auth-msg" role="alert">ERREUR // {{ $message }}</p>
        @enderror

        <label class="tel-auth-check" for="remember">
            <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember')) />
            <span>Se souvenir de moi</span>
        </label>

        <button type="submit" class="tel-btn fill">METTRE LE CONTACT ▸</button>
    </form>

    <p class="tel-auth-alt">Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
</x-tel.auth>
