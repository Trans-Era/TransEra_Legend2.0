<!DOCTYPE html>
{{-- Charte noir et rouge : le site est toujours en thème sombre (classe "dark" fixe). --}}
<html lang="fr" class="dark" x-data="layout()">
    <x-layouts.head />
    <body class="tel w-full h-full">
        {{-- Écran de chargement (première visite de la session) et fond animé --}}
        <x-tel.loader />
        <x-tel.background />

        <x-tel.navbar :brands="$brandsNav" :types="$typesNav" />

        <main class="tel-main">
            {{ $slot }}
        </main>

        <x-tel.footer />
    </body>
</html>
