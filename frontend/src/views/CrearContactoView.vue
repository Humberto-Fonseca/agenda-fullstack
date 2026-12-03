<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useContactosStore } from '@/stores/contactos'
import { useAvisosStore } from '@/stores/avisos'
import ContactoForm from '@/components/ContactoForm.vue'

const store = useContactosStore()
const avisos = useAvisosStore()
const router = useRouter()
const enviando = ref(false)

async function guardar(datos) {
  enviando.value = true
  try {
    const data = await store.crear(datos)
    avisos.exito(data.message)
    // Si el API devuelve el contacto creado se muestra su detalle; si no, la lista.
    router.push(data.data?.id ? `/agenda/${data.data.id}` : '/agenda')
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
          <h1 class="h4 mb-4"><i class="bi bi-person-plus"></i> Nuevo contacto</h1>
          <ContactoForm :enviando="enviando" texto-boton="Crear contacto" @enviar="guardar" />
        </div>
      </div>
    </div>
  </div>
</template>
