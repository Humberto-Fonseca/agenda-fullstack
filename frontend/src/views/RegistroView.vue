<script setup>
import { reactive, ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useAvisosStore } from '@/stores/avisos'
import ImagenInput from '@/components/ImagenInput.vue'
import { validarUsuario, validarPassword, validarImagen } from '@/utils/validaciones'

const auth = useAuthStore()
const avisos = useAvisosStore()
const router = useRouter()

const form = reactive({ nombre_de_usuario: '', password: '', confirmar: '', foto: null })
const errores = reactive({ nombre_de_usuario: '', password: '', confirmar: '', foto: '' })
const intentado = ref(false)

// Después del primer intento de envío, los errores se actualizan mientras se escribe.
watch(form, () => { if (intentado.value) validar() }, { deep: true })
const enviando = ref(false)
const errorServidor = ref('')

function validar() {
  errores.nombre_de_usuario = validarUsuario(form.nombre_de_usuario.trim())
  errores.password = validarPassword(form.password)
  errores.confirmar = form.password === form.confirmar ? '' : 'Las contraseñas no coinciden'
  errores.foto = validarImagen(form.foto)
  return Object.values(errores).every((e) => !e)
}

async function enviar() {
  errorServidor.value = ''
  intentado.value = true
  if (!validar()) return
  enviando.value = true
  try {
    // multipart/form-data para poder enviar la foto
    const datos = new FormData()
    datos.append('nombre_de_usuario', form.nombre_de_usuario.trim())
    datos.append('password', form.password)
    if (form.foto) datos.append('foto', form.foto)

    await auth.registrar(datos)
    await auth.login(form.nombre_de_usuario.trim(), form.password)
    avisos.exito('Cuenta creada correctamente')
    router.push('/agenda')
  } catch (e) {
    errorServidor.value = e.message
  } finally {
    enviando.value = false
  }
}
</script>

<template>
  <div class="row justify-content-center">
    <div class="col-sm-10 col-md-7 col-lg-6">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <h1 class="h4 mb-4 text-center"><i class="bi bi-person-plus"></i> Crear cuenta</h1>
          <div v-if="errorServidor" class="alert alert-danger">{{ errorServidor }}</div>
          <form novalidate @submit.prevent="enviar">
            <div class="mb-3">
              <label class="form-label" for="usuario">Nombre de usuario *</label>
              <input id="usuario" v-model="form.nombre_de_usuario" class="form-control" maxlength="50"
                :class="{ 'is-invalid': errores.nombre_de_usuario }" autocomplete="username" />
              <div class="invalid-feedback">{{ errores.nombre_de_usuario }}</div>
            </div>
            <div class="row">
              <div class="col-sm-6 mb-3">
                <label class="form-label" for="password">Contraseña *</label>
                <input id="password" v-model="form.password" type="password" class="form-control"
                  :class="{ 'is-invalid': errores.password }" autocomplete="new-password" />
                <div class="invalid-feedback">{{ errores.password }}</div>
              </div>
              <div class="col-sm-6 mb-3">
                <label class="form-label" for="confirmar">Confirmar contraseña *</label>
                <input id="confirmar" v-model="form.confirmar" type="password" class="form-control"
                  :class="{ 'is-invalid': errores.confirmar }" autocomplete="new-password" />
                <div class="invalid-feedback">{{ errores.confirmar }}</div>
              </div>
            </div>
            <ImagenInput v-model="form.foto" :error="errores.foto" etiqueta="Foto de perfil (opcional)" redonda />
            <button class="btn btn-primary w-100" :disabled="enviando">
              <span v-if="enviando" class="spinner-border spinner-border-sm me-1"></span>
              Registrarme
            </button>
          </form>
          <p class="text-center mt-3 mb-0 small">
            ¿Ya tienes cuenta? <RouterLink to="/login">Inicia sesión</RouterLink>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>
