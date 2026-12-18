/**
 * Filtres de la page /cars (marque + type).
 * L'état est lu depuis l'URL (?brand=ford&type=muscle-car) pour que les liens
 * du menu arrivent déjà filtrés, et l'URL est mise à jour à chaque changement.
 *
 * @param {Array<{brand: string, type: string}>} cars
 */
export function inventory(cars = []) {
  return {
    cars,
    activeBrand: 'all',
    activeType: 'all',
    init() {
      const params = new URLSearchParams(window.location.search)
      this.activeBrand = params.get('brand') || 'all'
      this.activeType = params.get('type') || 'all'
      this.$watch('activeBrand', () => this.syncUrl())
      this.$watch('activeType', () => this.syncUrl())
    },
    matches(brand, type) {
      return (this.activeBrand === 'all' || this.activeBrand === brand)
        && (this.activeType === 'all' || this.activeType === type)
    },
    get visibleCount() {
      return this.cars.filter((car) => this.matches(car.brand, car.type)).length
    },
    resetFilters() {
      this.activeBrand = 'all'
      this.activeType = 'all'
    },
    syncUrl() {
      const url = new URL(window.location.href)
      this.activeBrand === 'all' ? url.searchParams.delete('brand') : url.searchParams.set('brand', this.activeBrand)
      this.activeType === 'all' ? url.searchParams.delete('type') : url.searchParams.set('type', this.activeType)
      window.history.replaceState(null, '', url)
    },
    resetScroll() {
      window.scrollTo({ top: 350, behavior: 'smooth' })
      return false
    },
  }
}
