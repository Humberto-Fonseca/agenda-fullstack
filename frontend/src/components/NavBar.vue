<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useAvisosStore } from '@/stores/avisos'
import { decodificar } from '@/utils/texto'

const auth = useAuthStore()
const avisos = useAvisosStore()
const router = useRouter()

async function salir() {
  try {
    await auth.logout()
    avisos.exito('Sesión cerrada')
  } catch (e) {
    avisos.error(e.message)
  }
  router.push({ name: 'login' })
}
</script>

<template>
  <nav class="navbar navbar-expand-md navbar-dark bg-primary shadow-sm">
    <div class="container">
      <RouterLink class="navbar-brand fw-semibold" to="/">
        <i class="bi bi-journal-bookmark-fill me-1"></i> Agenda
      </RouterLink>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menú">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div id="menu" class="collapse navbar-collapse">
        <ul v-if="auth.autenticado" class="navbar-nav me-auto">
          <li class="nav-item"><RouterLink class="nav-link" to="/agenda">Contactos</RouterLink></li>
          <li class="nav-item"><RouterLink class="nav-link" to="/agenda/crear">Nuevo contacto</RouterLink></li>
        </ul>
        <ul class="navbar-nav ms-auto align-items-md-center">
          <template v-if="auth.autenticado">
            <li class="nav-item">
              <RouterLink class="nav-link d-flex align-items-center gap-2" to="/perfil">
                <img v-if="auth.usuario?.foto" :src="auth.usuario.foto" class="avatar avatar-sm" alt="" />
                <i v-else class="bi bi-person-circle fs-5"></i>
                {{ decodificar(auth.usuario?.nombre_de_usuario) }}
              </RouterLink>
            </li>
            <li class="nav-item">
              <button class="btn btn-outline-light btn-sm ms-md-2" @click="salir">
                <i class="bi bi-box-arrow-right"></i> Salir
              </button>
            </li>
          </template>
          <template v-else>
            <li class="nav-item"><RouterLink class="nav-link" to="/login">Iniciar sesión</RouterLink></li>
            <li class="nav-item"><RouterLink class="nav-link" to="/registro">Registrarse</RouterLink></li>
          </template>
        </ul>
      </div>
    </div>
  </nav>
</template>
