<script setup>
import { useAuthStore } from '@/stores/auth'
import { decodificar } from '@/utils/texto'

const auth = useAuthStore()
</script>

<template>
  <section class="hero text-center py-5 px-3 rounded-4 mb-4">
    <i class="bi bi-journal-bookmark-fill display-3 text-primary"></i>
    <h1 class="display-6 fw-bold mt-3">Agenda de contactos</h1>
    <p class="lead text-secondary mx-auto" style="max-width: 36rem">
      Guarda tus contactos con foto, teléfono, correo y notas. Tus datos solo los ves tú.
    </p>
    <div v-if="auth.autenticado" class="mt-4">
      <p class="mb-3">Hola, <strong>{{ decodificar(auth.usuario?.nombre_de_usuario) }}</strong></p>
      <RouterLink to="/agenda" class="btn btn-primary btn-lg me-2">
        <i class="bi bi-people"></i> Ver mis contactos
      </RouterLink>
      <RouterLink to="/agenda/crear" class="btn btn-outline-primary btn-lg">
        <i class="bi bi-person-plus"></i> Nuevo contacto
      </RouterLink>
    </div>
    <div v-else class="mt-4">
      <RouterLink to="/login" class="btn btn-primary btn-lg me-2">Iniciar sesión</RouterLink>
      <RouterLink to="/registro" class="btn btn-outline-primary btn-lg">Crear cuenta</RouterLink>
    </div>
  </section>

  <div class="row g-3">
    <div class="col-md-4" v-for="f in [
      { icono: 'bi-shield-lock', titulo: 'Acceso con token', texto: 'Cada petición se valida en el servidor con tu token de sesión.' },
      { icono: 'bi-images', titulo: 'Fotos', texto: 'Sube imágenes JPG, PNG o WEBP para tu perfil y tus contactos.' },
      { icono: 'bi-search', titulo: 'Búsqueda', texto: 'Encuentra contactos por nombre, apellido, teléfono o correo.' },
    ]" :key="f.titulo">
      <div class="card h-100 border-0 shadow-sm">
        <div class="card-body">
          <i class="bi fs-3 text-primary" :class="f.icono"></i>
          <h2 class="h6 mt-2">{{ f.titulo }}</h2>
          <p class="text-secondary small mb-0">{{ f.texto }}</p>
        </div>
      </div>
    </div>
  </div>
</template>
