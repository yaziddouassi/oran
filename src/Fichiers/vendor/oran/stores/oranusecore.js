import { defineStore } from 'pinia'

export const OranUseCore = defineStore('orancoreuse', {
  state: () => ({
    
  }),

  actions: {
    /**
     * Déclenche `callback` quand on clique en dehors de `element`.
     * Retourne une fonction `stop` pour retirer l'écouteur.
     *
     * @param {HTMLElement | Ref<HTMLElement>} element - élément (ou ref Vue) à surveiller
     * @param {Function} callback - fonction appelée au clic extérieur
     * @param {Object} options
     * @param {Array} options.ignore - éléments à ignorer (ex: bouton qui ouvre le menu)
     */
    clickOutside(element, callback, options = {}) {
      const { ignore = [] } = options

      const resolve = (el) => (el && 'value' in el ? el.value : el)

      const handler = (event) => {
        const target = resolve(element)
        if (!target) return

        const path = event.composedPath ? event.composedPath() : []
        const isInside = path.includes(target) || target.contains(event.target)
        if (isInside) return

        const isIgnored = ignore.some((el) => {
          const ignored = resolve(el)
          return ignored && (path.includes(ignored) || ignored.contains(event.target))
        })
        if (isIgnored) return

        callback(event)
      }

      document.addEventListener('pointerdown', handler, true)

      // Retourne la fonction pour arrêter l'écoute
      return () => document.removeEventListener('pointerdown', handler, true)
    }
  }
})