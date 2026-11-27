// El Back-End sanitiza la salida con htmlspecialchars(). Aquí se decodifican
// esas entidades para mostrar el texto original; Vue vuelve a escaparlo al
// renderizar con {{ }}, por lo que no se ejecuta HTML.
export function decodificar(texto) {
  if (texto == null) return ''
  const doc = new DOMParser().parseFromString(String(texto), 'text/html')
  return doc.documentElement.textContent
}
