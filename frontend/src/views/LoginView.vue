<script setup>
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useAvisosStore } from '@/stores/avisos'

const auth = useAuthStore()
const avisos = useAvisosStore()
const router = useRouter()
const route = useRoute()

const form = reactive({ nombre_de_usuario: '', password: '' })
const errores = reactive({ nombre_de_usuario: '', password: '' })
const enviando = ref(false)
const errorServidor = ref('')

function validar() {
  errores.nombre_de_usuario = form.nombre_de_usuario.trim() ? '' : 'Escriba su nombre de usuario'
  errores.password = form.password ? '' : 'Escriba su contraseña'
  return !errores.nombre_de_usuario && !errores.password
}

async function enviar() {
  errorServidor.value = ''
  if (!validar()) return
  enviando.value = true
  try {
    await auth.login(form.nombre_de_usuario.trim(), form.password)
    avisos.exito('Bienvenido')
    const destino = typeof route.query.redirect === 'string' ? route.query.redirect : '/agenda'
    router.push(destino)
  } catch (e) {
    errorServidor.value = e.message
  } finally {
    enviando.value = false
  }
}
</script>

<template>
  <div class="row justify-content-center">
    <div class="col-sm-10 col-md-6 col-lg-5">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <h1 class="h4 mb-4 text-center"><i class="bi bi-box-arrow-in-right"></i> Iniciar sesión</h1>
          <div v-if="errorServidor" class="alert alert-danger">{{ errorServidor }}</div>
          <form novalidate @submit.prevent="enviar">
            <div class="mb-3">
              <label class="form-label" for="usuario">Nombre de usuario</label>
              <input id="usuario" v-model="form.nombre_de_usuario" class="form-control"
                :class="{ 'is-invalid': errores.nombre_de_usuario }" autocomplete="username" />
              <div class="invalid-feedback">{{ errores.nombre_de_usuario }}</div>
            </div>
            <div class="mb-4">
              <label class="form-label" for="password">Contraseña</label>
              <input id="password" v-model="form.password" type="password" class="form-control"
                :class="{ 'is-invalid': errores.password }" autocomplete="current-password" />
              <div class="invalid-feedback">{{ errores.password }}</div>
            </div>
            <button class="btn btn-primary w-100" :disabled="enviando">
              <span v-if="enviando" class="spinner-border spinner-border-sm me-1"></span>
              Entrar
            </button>
          </form>
          <p class="text-center mt-3 mb-0 small">
            ¿No tienes cuenta? <RouterLink to="/registro">Regístrate</RouterLink>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>
