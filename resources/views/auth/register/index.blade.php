@section('meta_title', 'Creez votre compte - Suivis location Mustang')
@section('meta_description', 'En créant votre compte, vous simplifiez votre prochaine location de Mustang, Corvette et Pontiac. Accédez à votre rêve plus simplement.')
@section('meta_robots', 'noindex, follow')

<x-tel.auth mode="register">
    <header class="tel-auth-head">
        <h1>Créez votre <span class="tel-red">accès pilote</span></h1>
        <p>Un compte pour simplifier votre prochaine location de Mustang ou de Pontiac.</p>
    </header>

    <form class="tel-form tel-auth-form" action="{{ route('register.store') }}" method="POST" novalidate>
        @csrf

        <label for="email">IDENTIFIANT // ADRESSE MAIL</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="vous@exemple.fr"
            autocomplete="email" maxlength="255" required autofocus
            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror />
        @error('email')
            <p id="email-error" class="tel-auth-msg" role="alert">ERREUR // {{ $message }}</p>
        @enderror

        <label for="password">CODE D'ACCÈS // MOT DE PASSE</label>
        <div class="tel-auth-pass">
            <input id="password" type="password" name="password" placeholder="••••••••"
                autocomplete="new-password" required
                aria-describedby="password-help @error('password') password-error @enderror"
                @error('password') aria-invalid="true" @enderror />
            <button type="button" data-tel-reveal="password" aria-label="Afficher le mot de passe" aria-pressed="false">VOIR</button>
        </div>
        <p id="password-help" class="tel-auth-help">8 caractères minimum, avec une majuscule, une minuscule et un chiffre.</p>
        @error('password')
            <p id="password-error" class="tel-auth-msg" role="alert">ERREUR // {{ $message }}</p>
        @enderror

        <label for="password_confirmation">CONFIRMATION DU MOT DE PASSE</label>
        <input id="password_confirmation" type="password" name="password_confirmation" placeholder="••••••••"
            autocomplete="new-password" required />

        <label class="tel-auth-check" for="cgu">
            <input id="cgu" type="checkbox" name="cgu" value="1" required @checked(old('cgu'))
                @error('cgu') aria-invalid="true" aria-describedby="cgu-error" @enderror />
            <span>J'accepte les <a href="{{ url('cgu') }}">Termes de la CGU</a></span>
        </label>
        @error('cgu')
            <p id="cgu-error" class="tel-auth-msg" role="alert">ERREUR // {{ $message }}</p>
        @enderror

        <button type="submit" class="tel-btn fill">CRÉER MON COMPTE ▸</button>
    </form>

    <p class="tel-auth-alt">Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></p>
</x-tel.auth>
