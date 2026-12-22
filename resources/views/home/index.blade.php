<x-app-layout>
    @section('meta_title', 'Location Mustang', 'Accueil')
    @section('meta_description', 'Location de vehicule américaine. Notre flotte contient des Mustang, Corvette et Pontiac. Disponible à Metz, Thionville, Nancy, Strasbourg et au Luxembourg')
    <x-home.hero :cars="$cars" />
    <x-home.news />
    <x-car.featured />
    <x-home.google-reviews />
    <x-car.brands />
</x-app-layout>
