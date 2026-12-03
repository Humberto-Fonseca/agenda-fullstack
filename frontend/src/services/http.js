import { getApiUrl } from '@/config/api'
import { useAuthStore } from '@/stores/auth'
import router from '@/router'

/**
 * Petición HTTP al Back-End.
 *  - Antepone la URL de config.json.
 *  - Agrega "Authorization: Bearer TOKEN" si hay sesión.
 *  - Envía JSON, o FormData (multipart) cuando hay archivos.
 *  - Devuelve el JSON del servidor o lanza un Error con su "message".
 */
export async function request(ruta, { method = 'GET', body = null, params = null } = {}) {
  const auth = useAuthStore()
  const API_URL = await getApiUrl()

  let url = `${API_URL}/${ruta}`
  if (params) {
    const query = new URLSearchParams(Object.entries(params).filter(([, v]) => v !== '' && v != null))
    if ([...query].length) url += `?${query}`
  }

  const headers = {}
  if (auth.token) headers.Authorization = `Bearer ${auth.token}`

  let cuerpo = null
  if (body instanceof FormData) {
    cuerpo = body // el navegador pone Content-Type multipart/form-data con su boundary
  } else if (body) {
    headers['Content-Type'] = 'application/json'
    cuerpo = JSON.stringify(body)
  }

  let response
  try {
    response = await fetch(url, { method, headers, body: cuerpo })
  } catch {
    throw new Error('No se pudo conectar con el servidor. Revise la URL en config.json.')
  }

  let data
  try {
    data = await response.json()
  } catch {
    throw new Error('El servidor no respondió en formato JSON.')
  }

  // Token inválido o expirado: se cierra la sesión local y se manda al login.
  // Se reconoce por el código 401 o por success:false con un mensaje sobre el token,
  // porque otros Back-End pueden responder con código 200.
  const tokenRechazado = response.status === 401 || (!data.success && /token/i.test(data.message || ''))
  if (tokenRechazado && auth.token) {
    auth.limpiarSesion()
    router.push({ name: 'login', query: { redirect: router.currentRoute.value.fullPath } })
  }

  if (!data.success) throw new Error(data.message || 'Ocurrió un error')
  return data
}
