<script setup>
// Ventana de confirmación antes de una acción destructiva.
defineProps({
  visible: { type: Boolean, default: false },
  titulo: { type: String, default: 'Confirmar' },
  mensaje: { type: String, default: '¿Está seguro?' },
  procesando: { type: Boolean, default: false },
})
defineEmits(['confirmar', 'cancelar'])
</script>

<template>
  <Teleport to="body">
    <div v-if="visible" class="modal d-block" tabindex="-1" role="dialog" @click.self="$emit('cancelar')">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="bi bi-exclamation-triangle text-danger"></i> {{ titulo }}</h5>
            <button type="button" class="btn-close" aria-label="Cerrar" @click="$emit('cancelar')"></button>
          </div>
          <div class="modal-body">{{ mensaje }}</div>
          <div class="modal-footer">
            <button class="btn btn-outline-secondary" :disabled="procesando" @click="$emit('cancelar')">Cancelar</button>
            <button class="btn btn-danger" :disabled="procesando" @click="$emit('confirmar')">
              <span v-if="procesando" class="spinner-border spinner-border-sm me-1"></span>
              Eliminar
            </button>
          </div>
        </div>
      </div>
    </div>
    <div v-if="visible" class="modal-backdrop show"></div>
  </Teleport>
</template>
