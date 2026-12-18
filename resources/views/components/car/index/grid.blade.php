<section x-data="inventory(@js($cars->map(fn ($car) => ['brand' => $car->brand->slug, 'type' => $car->type->slug])->values()))" class="w-full py-12 px-4 bg-muted-100 dark:bg-muted-1000">
    <div class="relative w-full h-full max-w-7xl mx-auto">

        <!--Inventory toolbar-->
        <x-car.index.grid-toolbar :brands="$brands" />

        <!--Grid wrapper-->
        <div class="py-10">
            <div class="grid grid-cols-12 md:gap-12 pb-20">

                <!--Filtres par type-->
                <div class="col-span-12 mb-6 md:mb-0">
                    <x-car.index.grid-filters :types="$types" />
                </div>

                <!--Content-->
                <div class="col-span-12 lg:col-span-12">
                    <!--Subgrid-->
                    <x-car.index.grid-content :cars="$cars" :types="$types"/>

                    <!--Aucun résultat-->
                    <div x-show="visibleCount === 0" x-cloak class="py-16 text-center">
                        <p class="font-sans text-muted-500 dark:text-muted-400 mb-4">
                            Aucun véhicule ne correspond à ces filtres pour le moment.
                        </p>
                        <button type="button" @click="resetFilters()" class="px-5 py-3 text-sm text-white bg-primary-500 hover:bg-primary-600 transition-colors duration-300">
                            Voir toute la flotte
                        </button>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</section>
  