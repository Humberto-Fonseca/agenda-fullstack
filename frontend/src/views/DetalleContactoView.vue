<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useContactosStore } from '@/stores/contactos'
import { useAvisosStore } from '@/stores/avisos'
import ConfirmarModal from '@/components/ConfirmarModal.vue'
import { decodificar } from '@/utils/texto'

// Vista individual: GET contactos/detalle.php?id=
const store = useContactosStore()
const avisos = useAvisosStore()
const route = useRoute()
const router = useRouter()

const contacto = ref(null)
const confirmar = ref(false)
const eliminando = ref(false)

onMounted(async () => {
  try {
    contacto.value = await store.obtener(route.params.id)
  } catch (e) {
    avisos.error(e.message)
    router.replace('/agenda')
  }
})

const nombre = () => decodificar([contacto.value?.nombre, contacto.value?.apellido].filter(Boolean).join(' '))

async function eliminar() {
  eliminando.value = true
  try {
    const data = await store.eliminar(contacto.value.id)
    avisos.exito(data.message)
    router.push('/agenda')
  } catch (e) {
    avisos.error(e.message)
  } finally {
    eliminando.value = false
    confirmar.value = false
  }
}
</script>

<template>
  <div v-if="!contacto" class="text-center py-5"><div class="spinner-border text-primary"></div></div>

  <div v-else class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
          <div class="d-flex flex-wrap align-items-center gap-4 mb-4">
            <img v-if="contacto.foto" :src="contacto.foto" class="avatar avatar-lg" :alt="nombre()" />
            <div v-else class="avatar avatar-lg avatar-vacio"><i class="bi bi-person"></i></div>
            <div>
              <h1 class="h3 mb-1">{{ nombre() }}</h1>
              <span class="badge text-bg-light">Contacto #{{ contacto.id }}</span>
            </div>
          </div>
          <dl class="row mb-0 detalle">
            <dt class="col-sm-3"><i class="bi bi-telephone"></i> Teléfono</dt>
            <dd class="col-sm-9">{{ decodificar(contacto.telefono) }}</dd>
            <dt class="col-sm-3"><i class="bi bi-envelope"></i> Correo</dt>
            <dd class="col-sm-9">{{ decodificar(contacto.email) || '—' }}</dd>
            <dt class="col-sm-3"><i class="bi bi-geo-alt"></i> Dirección</dt>
            <dd class="col-sm-9">{{ decodificar(contacto.direccion) || '—' }}</dd>
            <dt class="col-sm-3"><i class="bi bi-journal-text"></i> Notas</dt>
            <dd class="col-sm-9 notas">{{ decodificar(contacto.notas) || '—' }}</dd>
          </dl>
        </div>
        <div class="card-footer bg-transparent d-flex justify-content-between">
          <RouterLink to="/agenda" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver</RouterLink>
          <div class="d-flex gap-2">
            <RouterLink :to="`/agenda/${contacto.id}/editar`" class="btn btn-primary">
              <i class="bi bi-pencil"></i> Editar
            </RouterLink>
            <button class="btn btn-outline-danger" @click="confirmar = true">
              <i class="bi bi-trash"></i> Eliminar
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <ConfirmarModal
    :visible="confirmar"
    titulo="Eliminar contacto"
    :mensaje="contacto ? `¿Eliminar a ${nombre()}? Esta acción no se puede deshacer.` : ''"
    :procesando="eliminando"
    @confirmar="eliminar"
    @cancelar="confirmar = false"
  />
</template>
