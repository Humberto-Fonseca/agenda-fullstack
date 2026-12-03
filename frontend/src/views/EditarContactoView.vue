<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useContactosStore } from '@/stores/contactos'
import { useAvisosStore } from '@/stores/avisos'
import ContactoForm from '@/components/ContactoForm.vue'

const store = useContactosStore()
const avisos = useAvisosStore()
const route = useRoute()
const router = useRouter()

const contacto = ref(null)
const enviando = ref(false)

onMounted(async () => {
  try {
    contacto.value = await store.obtener(route.params.id)
  } catch (e) {
    avisos.error(e.message)
    router.replace('/agenda')
  }
})

async function guardar(datos) {
  enviando.value = true
  try {
    const data = await store.actualizar(datos)
    avisos.exito(data.message)
    router.push(`/agenda/${route.params.id}`)
  } catch (e) {
    avisos.error(e.message)
  } finally {
    enviando.value = false
  }
}
</script>

<template>
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <h1 class="h4 mb-4"><i class="bi bi-pencil-square"></i> Editar contacto</h1>
          <div v-if="!contacto" class="text-center py-5"><div class="spinner-border text-primary"></div></div>
          <ContactoForm v-else :contacto="contacto" :enviando="enviando" texto-boton="Guardar cambios"
            @enviar="guardar" />
        </div>
      </div>
    </div>
  </div>
</template>
