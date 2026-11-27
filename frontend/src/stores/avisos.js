import { defineStore } from 'pinia'
import { ref } from 'vue'

// Mensajes de éxito y error visibles en toda la aplicación.
export const useAvisosStore = defineStore('avisos', () => {
  const avisos = ref([])
  let siguiente = 1

  function mostrar(mensaje, tipo = 'success', ms = 4000) {
    const id = siguiente++
    avisos.value.push({ id, mensaje, tipo })
    setTimeout(() => cerrar(id), ms)
  }

  function cerrar(id) {
    avisos.value = avisos.value.filter((a) => a.id !== id)
  }

  return {
    avisos,
    cerrar,
    exito: (m) => mostrar(m, 'success'),
    error: (m) => mostrar(m, 'danger', 6000),
  }
})
