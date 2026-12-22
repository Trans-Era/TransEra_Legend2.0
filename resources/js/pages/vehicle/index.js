export function vehicle() {
  return {
    activeSection: 'overview',
    activeTab: 'cash',
    activeOption: 'standard',
    toggleTabs(e) {
      const target = e.target.getAttribute('data-tab')
      this.activeTab = target
    },
    initScrollAnchors() {
      document
        .querySelectorAll('.scroll-link[href^="#"]')
        .forEach((trigger) => {
          trigger.onclick = function (e) {
            e.preventDefault()
            let hash = this.getAttribute('href')
            let target = document.querySelector(hash)
            // barre principale (72 px) + barre de la fiche (60 px)
            let headerOffset = 132
            let elementPosition = target.getBoundingClientRect().top + window.scrollY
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
