@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'icon' => 'lucide:user',
    'bag' => 'default',
    'autocomplete' => 'off',
])

@php
    $errorBag = $errors->getBag($bag);
    $hasError = $errorBag->has($name);
    // Les mots de passe ne sont jamais réaffichés après une erreur.
    $currentValue = $type === 'password' ? '' : old($name, $value);
@endphp

<div class="relative">
  <label for="{{ $bag }}-{{ $name }}" class="font-sans text-sm text-muted-400">{{ $label }}</label>
  <div class="group relative">
    <input
      id="{{ $bag }}-{{ $name }}"
      type="{{ $type }}"
      name="{{ $name }}"
      value="{{ $currentValue }}"
      autocomplete="{{ $autocomplete }}"
      placeholder="{{ $label }}"
      @if ($hasError) aria-invalid="true" aria-describedby="{{ $bag }}-{{ $name }}-error" @endif
      {{ $attributes->class([
          'pl-10 pr-3 py-2 h-10 text-sm leading-5 font-sans w-full bg-white text-muted-600 border',
          'focus-visible:shadow-lg focus-visible:shadow-muted-300/50 dark:focus-visible:shadow-muted-800/50',
          'placeholder:text-muted-300 dark:placeholder:text-muted-500 dark:bg-muted-800 dark:text-muted-200',
          'focus-visible:ring-0 outline-transparent focus-visible:outline-2 focus-visible:outline-dashed',
          'focus-visible:outline-muted-300 dark:focus-visible:outline-muted-600 focus-visible:outline-offset-2',
          'transition-all duration-300',
          'border-red-500 dark:border-red-500' => $hasError,
          'border-muted-300 focus-visible:border-muted-300 dark:border-muted-700 dark:focus-visible:border-muted-600' => ! $hasError,
      ]) }}
    />
    <div
      class="absolute top-0 left-0 h-10 w-10 flex justify-center items-center text-muted-400 group-focus-within:text-primary-500 transition-colors duration-300"
    >
      <i class="iconify w-4 h-4" data-icon="{{ $icon }}"></i>
    </div>
  </div>
  @if ($hasError)
    <p id="{{ $bag }}-{{ $name }}-error" class="mt-1 text-sm text-red-600" role="alert">{{ $errorBag->first($name) }}</p>
  @endif
</div>
