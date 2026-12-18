export function navbar() {
  return {
    scrolled: false,
    height: 60,
    mobileOpen: false,
    isChecked: false,
    megamenuOpened: false,
    openedMegamenu: '',
    // 'hover' ou 'click' : un menu ouvert au clic ne se ferme pas quand la souris sort.
    openedBy: '',
    // Vrai sur ordinateur (souris). Faux sur mobile/tablette : là, seul le clic compte.
    canHover: window.matchMedia('(hover: hover) and (pointer: fine)').matches,
    openMegamenu(id, by = 'click') {
      this.megamenuOpened = true
      this.openedMegamenu = id
      this.openedBy = by
    },
    closeMegamenu() {
      this.megamenuOpened = false
      this.openedMegamenu = ''
      this.openedBy = ''
    },
    isOpen(id) {
      return this.megamenuOpened && this.openedMegamenu === id
    },
    toggleMegamenu(id) {
      // Menu déjà ouvert au survol : le clic le "fixe" au lieu de le refermer.
      if (this.isOpen(id) && this.openedBy === 'click') {
        this.closeMegamenu()
      } else {
        this.openMegamenu(id, 'click')
      }
    },
    hoverMegamenu(id) {
      if (!this.canHover || this.openedBy === 'click') return
      this.openMegamenu(id, 'hover')
    },
    hoverLeave() {
      if (this.canHover && this.openedBy === 'hover') this.closeMegamenu()
    },
    closeWithEscape() {
      if (!this.megamenuOpened) return
      const trigger = this.$root.querySelector(`[aria-controls="${this.openedMegamenu}"]`)
      this.closeMegamenu()
      trigger?.focus()
    },
    scroll() {
      let scrollValue = window.scrollY
      if (scrollValue >= this.height) {
        this.scrolled = true
      } else {
        this.scrolled = false
      }
    },
    openSearch() {
      const input = document.getElementById('navbar-search-field')
      this.$store.app.searchOpened = true
      input.focus()
    },
    initScrollAnchors() {
      document
        .querySelectorAll('.scroll-link[href^="#"]')
        .forEach((trigger) => {
          trigger.onclick = function (e) {
            e.preventDefault()
            let hash = this.getAttribute('href')
            let target = document.querySelector(hash)
            let headerOffset = 100
            let elementPosition = target.offsetTop
            let offsetPosition = elementPosition - headerOffset

            window.scrollTo({
              top: offsetPosition,
              behavior: 'smooth',
            })
          }
        })
    },
  }
}
