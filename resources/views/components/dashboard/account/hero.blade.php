@php($user = auth()->user())
<div class="py-8 px-4 md:px-6 pb-24">
  <!--Profile block-->
  <div class="text-center w-full max-w-4xl mx-auto my-6">
    <div class="relative h-24 w-24 rounded-full mx-auto mb-4">
      <img class="rounded-full" src="/img/photo/pp.webp" alt="User image" />
    </div>
    <h3
      class="font-sans font-light text-2xl text-muted-800 dark:text-muted-50"
    >
      {{ $user->name ?: 'Votre profil' }}
    </h3>
    <p class="font-sans text-muted-400">{{ $user->email }}</p>
  </div>

  <div class="w-full max-w-xl mx-auto space-y-12">
    <!--Profil-->
    <form method="POST" action="{{ route('account.update') }}" novalidate>
      @csrf
      @method('PUT')
      <h4 class="font-sans text-xs tracking-wider uppercase text-muted-500 pb-4 mb-4 border-b border-muted-200 dark:border-muted-800">
        A propos de vous
      </h4>
      <div class="grid md:grid-cols-2 gap-x-6 gap-y-4">
        <x-dashboard.account.field name="name" label="Votre nom et prénom" :value="$user->name" autocomplete="name" maxlength="255" />
        <x-dashboard.account.field name="adress" label="Votre adresse" :value="$user->adress" icon="lucide:map-pin" autocomplete="street-address" maxlength="255" />
        <x-dashboard.account.field name="email" label="Votre adresse mail" type="email" :value="$user->email" icon="lucide:mail" autocomplete="email" maxlength="255" required />
        <x-dashboard.account.field name="birth" label="Votre date de naissance" type="date" :value="$user->birth" icon="lucide:calendar-heart" autocomplete="bday" max="{{ now()->subDay()->toDateString() }}" />
      </div>
      <button type="submit" class="relative font-sans font-normal inline-flex items-center justify-center leading-5 no-underline mt-6 w-full space-x-1 text-white bg-muted-800 dark:bg-primary-600 h-12 px-5 py-3 text-base hover:bg-muted-700 dark:hover:bg-primary-500 hover:shadow-xl hover:shadow-muted-300/20 dark:hover:shadow-primary-600/20 tw-accessibility transition-all duration-300">
        Enregistrer
      </button>
    </form>

    <!--Mot de passe-->
    <form method="POST" action="{{ route('account.password') }}" novalidate>
      @csrf
      @method('PUT')
      <h4 class="font-sans text-xs tracking-wider uppercase text-muted-500 pb-4 mb-4 border-b border-muted-200 dark:border-muted-800">
        Mot de passe
      </h4>
      <div class="grid gap-y-4">
        <x-dashboard.account.field bag="updatePassword" name="current_password" label="Mot de passe actuel" type="password" icon="lucide:lock" autocomplete="current-password" required />
        <div class="grid md:grid-cols-2 gap-x-6 gap-y-4">
          <x-dashboard.account.field bag="updatePassword" name="password" label="Nouveau mot de passe" type="password" icon="lucide:key-round" autocomplete="new-password" minlength="8" required />
          <x-dashboard.account.field bag="updatePassword" name="password_confirmation" label="Confirmez le mot de passe" type="password" icon="lucide:key-round" autocomplete="new-password" required />
        </div>
        <p class="text-xs text-muted-500">8 caractères minimum, avec une majuscule, une minuscule et un chiffre.</p>
      </div>
      <button type="submit" class="relative font-sans font-normal inline-flex items-center justify-center leading-5 no-underline mt-6 w-full space-x-1 text-white bg-muted-800 dark:bg-primary-600 h-12 px-5 py-3 text-base hover:bg-muted-700 dark:hover:bg-primary-500 hover:shadow-xl hover:shadow-muted-300/20 dark:hover:shadow-primary-600/20 tw-accessibility transition-all duration-300">
        Modifier le mot de passe
      </button>
    </form>
  </div>
</div>
