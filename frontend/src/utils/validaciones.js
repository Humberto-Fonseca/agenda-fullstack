// Reglas de validación del lado del cliente (las mismas que valida el Back-End).
export const TIPOS_IMAGEN = ['image/jpeg', 'image/png', 'image/webp']
export const MAX_IMAGEN = 2 * 1024 * 1024

export function validarUsuario(nombre) {
  if (!nombre) return 'El nombre de usuario es obligatorio'
  if (!/^[A-Za-z0-9_.-]{3,50}$/.test(nombre))
    return 'De 3 a 50 caracteres: letras, números, punto, guion o guion bajo'
  return ''
}

export function validarPassword(password) {
  if (!password) return 'La contraseña es obligatoria'
  if (password.length < 6) return 'Debe tener al menos 6 caracteres'
  return ''
}

export function validarImagen(archivo, obligatoria = false) {
  if (!archivo) return obligatoria ? 'La foto es obligatoria' : ''
  if (!TIPOS_IMAGEN.includes(archivo.type)) return 'Formato no permitido. Use JPG, PNG o WEBP'
  if (archivo.size > MAX_IMAGEN) return 'La imagen no debe pesar más de 2 MB'
  return ''
}

export function validarTelefono(telefono) {
  if (!telefono) return 'El teléfono es obligatorio'
  if (!/^\+?[0-9\s()-]{7,20}$/.test(telefono)) return 'Teléfono inválido (7 a 20 dígitos)'
  return ''
}

export function validarEmail(email) {
  if (!email) return ''
  if (email.length > 120 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return 'Correo electrónico inválido'
  return ''
}
