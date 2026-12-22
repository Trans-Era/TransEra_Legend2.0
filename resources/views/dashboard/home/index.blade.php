@section('meta_title', 'Tableau de bord')
@section('meta_description', 'Votre espace Trans Era Legend : vos locations de voitures américaines, vos documents et vos offres.')
@section('meta_robots', 'noindex, nofollow')

<x-dashboard-layout>
    <x-dashboard.home.hero :lastReservation="$lastReservation" :penultimateReservation="$penultimateReservation"/>
</x-dashboard-layout>
