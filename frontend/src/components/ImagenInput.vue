<script setup>
import { ref, watch, onBeforeUnmount } from 'vue'
import { TIPOS_IMAGEN } from '@/utils/validaciones'

// Selector de imagen con vista previa. v-model = File | null
const props = defineProps({
  modelValue: { type: File, default: null },
  actual: { type: String, default: null }, // URL de la foto guardada
  error: { type: String, default: '' },
  etiqueta: { type: String, default: 'Foto' },
  redonda: { type: Boolean, default: false },
})
const emit = defineEmits(['update:modelValue'])

const vista = ref(props.actual)
let urlTemporal = null

watch(() => props.actual, (url) => { if (!props.modelValue) vista.value = url })

function elegir(evento) {
  const archivo = evento.target.files[0] ?? null
  if (urlTemporal) URL.revokeObjectURL(urlTemporal)
  urlTemporal = archivo ? URL.createObjectURL(archivo) : null
  vista.value = urlTemporal ?? props.actual
  emit('update:modelValue', archivo)
}

onBeforeUnmount(() => { if (urlTemporal) URL.revokeObjectURL(urlTemporal) })
</script>

<template>
  <div class="mb-3">
    <label class="form-label">{{ etiqueta }}</label>
    <div class="d-flex align-items-center gap-3">
      <div class="preview" :class="{ 'rounded-circle': redonda }">
        <img v-if="vista" :src="vista" alt="Vista previa" />
        <i v-else class="bi bi-image text-secondary fs-2"></i>
      </div>
      <div class="flex-grow-1">
        <input
          type="file"
          class="form-control"
          :class="{ 'is-invalid': error }"
          :accept="TIPOS_IMAGEN.join(',')"
          @change="elegir"
        />
        <div class="form-text">JPG, PNG o WEBP · máximo 2 MB</div>
        <div v-if="error" class="invalid-feedback d-block">{{ error }}</div>
      </div>
    </div>
  </div>
</template>
