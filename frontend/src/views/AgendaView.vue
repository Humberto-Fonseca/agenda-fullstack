<script setup>
import { ref, computed, onMounted } from 'vue'
import { useContactosStore } from '@/stores/contactos'
import { useAvisosStore } from '@/stores/avisos'
import ConfirmarModal from '@/components/ConfirmarModal.vue'
import { decodificar } from '@/utils/texto'

const store = useContactosStore()
const avisos = useAvisosStore()

const buscar = ref('')
const aEliminar = ref(null)
const eliminando = ref(false)
async function cargar() {
  try {
    await store.listar()
  } catch (e) {
    avisos.error(e.message)
  }
}

// Búsqueda en el navegador sobre los contactos que devolvió listar.php:
// funciona igual con el Back-End de cualquier equipo.
const normalizar = (t) => decodificar(t).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase()
const visibles = computed(() => {
  const q = normalizar(buscar.value.trim())
  if (!q) return store.lista
  return store.lista.filter((c) =>
    [c.nombre, c.apellido, c.telefono, c.email].some((campo) => normalizar(campo).includes(q)),
  )
})

async function confirmarEliminar() {
  eliminando.value = true
  try {
    const data = await store.eliminar(aEliminar.value.id)
    avisos.exito(data.message)
    aEliminar.value = null
  } catch (e) {
    avisos.error(e.message)
  } finally {
    eliminando.value = false
  }
}

function nombreCompleto(c) {
  return decodificar([c.nombre, c.apellido].filter(Boolean).join(' '))
}

onMounted(cargar)
</script>

<template>
  <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0"><i class="bi bi-people"></i> Mis contactos</h1>
    <RouterLink to="/agenda/crear" class="btn btn-primary">
      <i class="bi bi-person-plus"></i> Nuevo contacto
    </RouterLink>
  </div>

  <div class="input-group mb-4">
    <span class="input-group-text"><i class="bi bi-search"></i></span>
    <input v-model="buscar" class="form-control" placeholder="Buscar por nombre, apellido, teléfono o correo" />
  </div>

  <div v-if="store.cargando && !store.lista.length" class="text-center py-5">
    <div class="spinner-border text-primary"></div>
  </div>

  <div v-else-if="!visibles.length" class="text-center text-secondary py-5">
    <i class="bi bi-person-x display-5"></i>
    <p class="mt-2">{{ buscar ? 'No hay contactos que coincidan.' : 'Aún no tienes contactos.' }}</p>
  </div>

  <div v-else class="row g-3">
    <div v-for="c in visibles" :key="c.id" class="col-sm-6 col-lg-4">
      <div class="card contacto h-100 border-0 shadow-sm">
        <div class="card-body d-flex gap-3">
          <img v-if="c.foto" :src="c.foto" class="avatar" :alt="nombreCompleto(c)" />
          <div class="avatar avatar-vacio" v-else><i class="bi bi-person"></i></div>
          <div class="min-w-0">
            <h2 class="h6 mb-1 text-truncate">{{ nombreCompleto(c) }}</h2>
            <div class="small text-secondary"><i class="bi bi-telephone"></i> {{ decodificar(c.telefono) }}</div>
            <div v-if="c.email" class="small text-secondary text-truncate">
              <i class="bi bi-envelope"></i> {{ decodificar(c.email) }}
            </div>
            <div v-if="c.direccion" class="small text-secondary text-truncate">
              <i class="bi bi-geo-alt"></i> {{ decodificar(c.direccion) }}
            </div>
          </div>
        </div>
        <div class="card-footer bg-transparent border-0 d-flex justify-content-end gap-2 pt-0">
          <RouterLink :to="`/agenda/${c.id}`" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-eye"></i> Ver
          </RouterLink>
          <RouterLink :to="`/agenda/${c.id}/editar`" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil"></i> Editar
          </RouterLink>
          <button class="btn btn-sm btn-outline-danger" @click="aEliminar = c">
            <i class="bi bi-trash"></i> Eliminar
          </button>
        </div>
      </div>
    </div>
  </div>

  <ConfirmarModal
    :visible="!!aEliminar"
    titulo="Eliminar contacto"
    :mensaje="aEliminar ? `¿Eliminar a ${nombreCompleto(aEliminar)}? Esta acción no se puede deshacer.` : ''"
    :procesando="eliminando"
    @confirmar="confirmarEliminar"
    @cancelar="aEliminar = null"
  />
</template>
