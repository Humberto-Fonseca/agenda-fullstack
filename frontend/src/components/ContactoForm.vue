<script setup>
import { reactive, ref, watch } from 'vue'
import ImagenInput from '@/components/ImagenInput.vue'
import { decodificar } from '@/utils/texto'
import { validarTelefono, validarEmail, validarImagen } from '@/utils/validaciones'

// Formulario compartido para crear y editar contactos.
const props = defineProps({
  contacto: { type: Object, default: null }, // null = nuevo
  enviando: { type: Boolean, default: false },
  textoBoton: { type: String, default: 'Guardar' },
})
const emit = defineEmits(['enviar'])

const CAMPOS = ['nombre', 'apellido', 'telefono', 'email', 'direccion', 'notas']
const form = reactive({ nombre: '', apellido: '', telefono: '', email: '', direccion: '', notas: '' })
const foto = ref(null)
const errores = reactive({ nombre: '', telefono: '', email: '', direccion: '', notas: '', foto: '' })
const intentado = ref(false)

// Después del primer intento de envío, los errores se actualizan mientras se escribe.
watch([form, foto], () => { if (intentado.value) validar() }, { deep: true })

// Al editar se llenan los campos con el texto original (decodificado).
watch(
  () => props.contacto,
  (c) => { if (c) CAMPOS.forEach((k) => (form[k] = decodificar(c[k]))) },
  { immediate: true },
)

function validar() {
  const nombre = form.nombre.trim()
  errores.nombre = !nombre ? 'El nombre es obligatorio' : nombre.length > 100 ? 'Máximo 100 caracteres' : ''
  errores.telefono = validarTelefono(form.telefono.trim())
  errores.email = validarEmail(form.email.trim())
  errores.direccion = form.direccion.length > 255 ? 'Máximo 255 caracteres' : ''
  errores.notas = form.notas.length > 2000 ? 'Máximo 2000 caracteres' : ''
  // La foto es obligatoria solo al crear.
  errores.foto = validarImagen(foto.value, !props.contacto)
  return Object.values(errores).every((e) => !e)
}

function enviar() {
  intentado.value = true
  if (!validar()) return
  const datos = new FormData()
  CAMPOS.forEach((k) => datos.append(k, form[k].trim()))
  if (props.contacto) datos.append('id', props.contacto.id)
  if (foto.value) datos.append('foto', foto.value)
  emit('enviar', datos)
}
</script>

<template>
  <form novalidate @submit.prevent="enviar">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label" for="nombre">Nombre *</label>
        <input id="nombre" v-model="form.nombre" class="form-control" maxlength="100"
          :class="{ 'is-invalid': errores.nombre }" />
        <div class="invalid-feedback">{{ errores.nombre }}</div>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label" for="apellido">Apellido</label>
        <input id="apellido" v-model="form.apellido" class="form-control" maxlength="100" />
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label" for="telefono">Teléfono *</label>
        <input id="telefono" v-model="form.telefono" type="tel" class="form-control" maxlength="20"
          :class="{ 'is-invalid': errores.telefono }" placeholder="961 123 4567" />
        <div class="invalid-feedback">{{ errores.telefono }}</div>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label" for="email">Correo electrónico</label>
        <input id="email" v-model="form.email" type="email" class="form-control" maxlength="120"
          :class="{ 'is-invalid': errores.email }" />
        <div class="invalid-feedback">{{ errores.email }}</div>
      </div>
      <div class="col-12 mb-3">
        <label class="form-label" for="direccion">Dirección</label>
        <input id="direccion" v-model="form.direccion" class="form-control" maxlength="255"
          :class="{ 'is-invalid': errores.direccion }" />
        <div class="invalid-feedback">{{ errores.direccion }}</div>
      </div>
      <div class="col-12 mb-3">
        <label class="form-label" for="notas">Notas</label>
        <textarea id="notas" v-model="form.notas" rows="3" class="form-control"
          :class="{ 'is-invalid': errores.notas }"></textarea>
        <div class="invalid-feedback">{{ errores.notas }}</div>
      </div>
    </div>

    <ImagenInput v-model="foto" :actual="contacto?.foto" :error="errores.foto"
      :etiqueta="contacto ? 'Foto (déjala vacía para conservar la actual)' : 'Foto *'" />

    <div class="d-flex gap-2 justify-content-end">
      <RouterLink :to="contacto ? `/agenda/${contacto.id}` : '/agenda'" class="btn btn-outline-secondary">Cancelar</RouterLink>
      <button class="btn btn-primary" :disabled="enviando">
        <span v-if="enviando" class="spinner-border spinner-border-sm me-1"></span>
        {{ textoBoton }}
      </button>
    </div>
  </form>
</template>
