{{-- Champ du formulaire « Mon compte » (style HUD). $bag : sac d'erreurs (profil ou mot de passe). --}}
@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'icon' => null,
    'bag' => 'default',
    'autocomplete' => 'off',
])

@php
    $errorBag = $errors->getBag($bag);
    $hasError = $errorBag->has($name);
    $id = $bag . '-' . $name;
    // Les mots de passe ne sont jamais réaffichés après une erreur.
    $currentValue = $type === 'password' ? '' : old($name, $value);
    $describedBy = trim($attributes->get('aria-describedby', '') . ($hasError ? " {$id}-error" : ''));
@endphp

<div class="tel-field">
    <label for="{{ $id }}">{{ mb_strtoupper($label) }}</label>
    <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $currentValue }}" autocomplete="{{ $autocomplete }}"
        @if ($hasError) aria-invalid="true" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->except('aria-describedby') }} />
    @if ($hasError)
        <p id="{{ $id }}-error" class="tel-auth-msg" role="alert">ERREUR // {{ $errorBag->first($name) }}</p>
    @endif
</div>
