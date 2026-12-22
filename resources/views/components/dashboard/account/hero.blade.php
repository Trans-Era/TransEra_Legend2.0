{{-- Mon compte : profil et mot de passe --}}
@php
    $user = auth()->user();
    $initials = collect(preg_split('/\s+/', trim($user->name ?: $user->email)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('');
@endphp

<header class="tel-dash-head">
    <span class="tel-tag">[ MON COMPTE ]</span>
    <div class="tel-dash-id">
        <span class="tel-dash-avatar is-big" aria-hidden="true">{{ $initials }}</span>
        <div>
            <h1>{{ $user->name ?: 'Votre profil' }}</h1>
            <p class="tel-dash-sub">{{ $user->email }}</p>
        </div>
    </div>
</header>

<div class="tel-dash-forms">
    <form class="tel-panel tel-corners tel-dash-form" method="POST" action="{{ route('account.update') }}" novalidate>
        @csrf
        @method('PUT')
        <h2><span class="tel-red">01</span> À PROPOS DE VOUS</h2>
        <div class="tel-dash-fields">
            <x-dashboard.account.field name="name" label="Votre nom et prénom" :value="$user->name" autocomplete="name" maxlength="255" />
            <x-dashboard.account.field name="adress" label="Votre adresse" :value="$user->adress" autocomplete="street-address" maxlength="255" />
            <x-dashboard.account.field name="email" label="Votre adresse mail" type="email" :value="$user->email" autocomplete="email" maxlength="255" required />
            <x-dashboard.account.field name="birth" label="Votre date de naissance" type="date" :value="$user->birth" autocomplete="bday" max="{{ now()->subDay()->toDateString() }}" />
        </div>
        <button type="submit" class="tel-btn fill">ENREGISTRER ▸</button>
    </form>

    <form class="tel-panel tel-dash-form" method="POST" action="{{ route('account.password') }}" novalidate>
        @csrf
        @method('PUT')
        <h2><span class="tel-red">02</span> MOT DE PASSE</h2>
        <div class="tel-dash-fields">
            <x-dashboard.account.field bag="updatePassword" name="current_password" label="Mot de passe actuel" type="password" autocomplete="current-password" required />
            <x-dashboard.account.field bag="updatePassword" name="password" label="Nouveau mot de passe" type="password" autocomplete="new-password" minlength="8" required aria-describedby="pwd-help" />
            <x-dashboard.account.field bag="updatePassword" name="password_confirmation" label="Confirmez le mot de passe" type="password" autocomplete="new-password" required />
        </div>
        <p id="pwd-help" class="tel-auth-help">8 caractères minimum, avec une majuscule, une minuscule et un chiffre.</p>
        <button type="submit" class="tel-btn ghost">MODIFIER LE MOT DE PASSE ▸</button>
    </form>
</div>
