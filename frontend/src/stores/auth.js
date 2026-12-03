import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { request } from '@/services/http'

const CLAVE = 'agenda_sesion'

// Store de autenticación: guarda el token y el usuario en Pinia.
// Se respalda en localStorage solo para no perder la sesión al recargar;
// todos los datos se obtienen siempre del Back-End.
export const useAuthStore = defineStore('auth', () => {
  const guardado = leerSesion()
  const token = ref(guardado?.token ?? null)
  const usuario = ref(guardado?.usuario ?? null)

  const autenticado = computed(() => !!token.value)

  function guardarSesion() {
    if (token.value) {
      localStorage.setItem(CLAVE, JSON.stringify({ token: token.value, usuario: usuario.value }))
    } else {
      localStorage.removeItem(CLAVE)
    }
  }

  function limpiarSesion() {
    token.value = null
    usuario.value = null
    guardarSesion()
  }

  async function login(nombre_de_usuario, password) {
    const data = await request('auth/login.php', {
      method: 'POST',
      body: { nombre_de_usuario, password },
    })
    token.value = data.token
    usuario.value = data.usuario ?? data.data ?? null
    guardarSesion()
    return data
  }

  async function registrar(formData) {
    return request('auth/registrar.php', { method: 'POST', body: formData })
  }

  async function logout() {
    try {
      // POST application/json con el token en el header Authorization
      await request('auth/logout.php', { method: 'POST', body: {} })
    } finally {
      limpiarSesion()
    }
  }

  async function cargarPerfil() {
    // GET auth/perfil.php → { success, data: { id, nombre_de_usuario, foto, ... } }
    const data = await request('auth/perfil.php')
    usuario.value = { ...usuario.value, ...(data.data ?? data.usuario) }
    guardarSesion()
    return usuario.value
  }

  async function editarPerfil(formData) {
    const data = await request('auth/editar.php', { method: 'POST', body: formData })
    // Se vuelve a pedir el perfil: así no depende de lo que devuelva editar.php.
    try {
      await cargarPerfil()
    } catch {
      usuario.value = { ...usuario.value, ...(data.data ?? data.usuario ?? {}) }
      guardarSesion()
    }
    return data
  }

  return { token, usuario, autenticado, login, registrar, logout, cargarPerfil, editarPerfil, limpiarSesion }
})

function leerSesion() {
  try {
    return JSON.parse(localStorage.getItem(CLAVE))
  } catch {
    return null
  }
}
