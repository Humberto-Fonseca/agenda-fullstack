// La URL del API se lee de /public/config.json (no está escrita en el código).
// Para usar el Back-End de otro equipo basta con editar ese archivo y recargar.
let apiUrl = null

export async function getApiUrl() {
  if (apiUrl) return apiUrl

  // Ruta relativa: funciona dentro del subdirectorio de GitHub Pages (/agenda-fullstack/).
  // no-store: siempre se lee la versión actual del archivo, sin recompilar.
  const response = await fetch('./config.json', { cache: 'no-store' })
  if (!response.ok) throw new Error('No se pudo leer config.json')

  const config = await response.json()
  if (!config.API_URL) throw new Error('config.json no tiene API_URL')

  apiUrl = config.API_URL.replace(/\/+$/, '')
  return apiUrl
}
