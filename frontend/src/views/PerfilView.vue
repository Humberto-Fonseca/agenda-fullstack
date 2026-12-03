<script setup>
import { reactive, ref, watch, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useAvisosStore } from '@/stores/avisos'
import ImagenInput from '@/components/ImagenInput.vue'
import { decodificar } from '@/utils/texto'
import { validarUsuario, validarPassword, validarImagen } from '@/utils/validaciones'

const auth = useAuthStore()
const avisos = useAvisosStore()

const perfil = ref(null)
const form = reactive({ nombre_de_usuario: '', password_actual: '', password: '', foto: null })
const errores = reactive({ nombre_de_usuario: '', password_actual: '', password: '', foto: '' })
const intentado = ref(false)

// Después del primer intento de envío, los errores se actualizan mientras se escribe.
watch(form, () => { if (intentado.value) validar() }, { deep: true })
const enviando = ref(false)
const claveImagen = ref(0) // reinicia el selector de imagen después de guardar

async function cargar() {
  try {
    perfil.value = await auth.cargarPerfil()
    form.nombre_de_usuario = decodificar(perfil.value.nombre_de_usuario)
  } catch (e) {
    avisos.error(e.message)
  }
}

function validar() {
  errores.nombre_de_usuario = validarUsuario(form.nombre_de_usuario.trim())
  errores.password = form.password ? validarPassword(form.password) : ''
  errores.password_actual = form.password && !form.password_actual ? 'Escriba su contraseña actual' : ''
  errores.foto = validarImagen(form.foto)
  return Object.values(errores).every((e) => !e)
}

async function guardar() {
  intentado.value = true
  if (!validar()) return
  const datos = new FormData()
  if (form.nombre_de_usuario.trim() !== decodificar(perfil.value.nombre_de_usuario)) {
    datos.append('nombre_de_usuario', form.nombre_de_usuario.trim())
  }
  if (form.password) {
    datos.append('password_actual', form.password_actual)
    datos.append('password', form.password)
  }
  if (form.foto) datos.append('foto', form.foto)
  if (![...datos.keys()].length) {
    avisos.error('No hay cambios para guardar')
    return
  }

  enviando.value = true
  try {
    const data = await auth.editarPerfil(datos)
    avisos.exito(data.message)
    form.password_actual = ''
    form.password = ''
    form.foto = null
    claveImagen.value++
    await cargar()
  } catch (e) {
    avisos.error(e.message)
  } finally {
    enviando.value = false
  }
}

onMounted(cargar)
</script>

<template>
  <div v-if="!perfil" class="text-center py-5"><div class="spinner-border text-primary"></div></div>

  <div v-else class="row g-4">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body p-4">
          <img v-if="perfil.foto" :src="perfil.foto" class="avatar avatar-lg mb-3" alt="Foto de perfil" />
          <div v-else class="avatar avatar-lg avatar-vacio mx-auto mb-3"><i class="bi bi-person"></i></div>
          <h1 class="h5 mb-1">{{ decodificar(perfil.nombre_de_usuario) }}</h1>
          <p v-if="perfil.fecha_registro" class="text-secondary small mb-3">
            Miembro desde {{ new Date(String(perfil.fecha_registro).replace(' ', 'T')).toLocaleDateString('es-MX') }}
          </p>
          <span v-if="perfil.total_contactos != null" class="badge text-bg-primary fs-6">
            <i class="bi bi-people"></i> {{ perfil.total_contactos }} contactos
          </span>
        </div>
      </div>
    </div>

    <div class="col-md-8">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
          <h2 class="h5 mb-4"><i class="bi bi-gear"></i> Editar perfil</h2>
          <form novalidate @submit.prevent="guardar">
            <div class="mb-3">
              <label class="form-label" for="usuario">Nombre de usuario</label>
              <input id="usuario" v-model="form.nombre_de_usuario" class="form-control" maxlength="50"
                :class="{ 'is-invalid': errores.nombre_de_usuario }" />
              <div class="invalid-feedback">{{ errores.nombre_de_usuario }}</div>
            </div>
            <div class="row">
              <div class="col-sm-6 mb-3">
                <label class="form-label" for="actual">Contraseña actual</label>
                <input id="actual" v-model="form.password_actual" type="password" class="form-control"
                  :class="{ 'is-invalid': errores.password_actual }" autocomplete="current-password" />
                <div class="invalid-feedback">{{ errores.password_actual }}</div>
              </div>
              <div class="col-sm-6 mb-3">
                <label class="form-label" for="nueva">Nueva contraseña</label>
                <input id="nueva" v-model="form.password" type="password" class="form-control"
                  :class="{ 'is-invalid': errores.password }" autocomplete="new-password" />
                <div class="invalid-feedback">{{ errores.password }}</div>
                <div class="form-text">Déjala vacía para no cambiarla.</div>
              </div>
            </div>
            <ImagenInput :key="claveImagen" v-model="form.foto" :actual="perfil.foto" :error="errores.foto"
              etiqueta="Foto de perfil" redonda />
            <div class="text-end">
              <button class="btn btn-primary" :disabled="enviando">
                <span v-if="enviando" class="spinner-border spinner-border-sm me-1"></span>
                Guardar cambios
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>
