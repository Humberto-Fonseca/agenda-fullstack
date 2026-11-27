import { defineStore } from 'pinia'
import { ref } from 'vue'
import { request } from '@/services/http'

// Store de contactos: todas las operaciones se hacen contra el Back-End.
export const useContactosStore = defineStore('contactos', () => {
  const lista = ref([])
  const cargando = ref(false)

  async function listar(buscar = '') {
    cargando.value = true
    try {
      const data = await request('contactos/index.php', { params: { buscar } })
      lista.value = data.contactos
      return data.contactos
    } finally {
      cargando.value = false
    }
  }

  async function obtener(id) {
    const data = await request('contactos/detalle.php', { params: { id } })
    return data.contacto
  }

  async function crear(formData) {
    return request('contactos/crear.php', { method: 'POST', body: formData })
  }

  async function actualizar(formData) {
    return request('contactos/actualizar.php', { method: 'POST', body: formData })
  }

  async function eliminar(id) {
    const data = await request('contactos/eliminar.php', { method: 'POST', body: { id } })
    lista.value = lista.value.filter((c) => c.id !== id)
    return data
  }

  return { lista, cargando, listar, obtener, crear, actualizar, eliminar }
})
