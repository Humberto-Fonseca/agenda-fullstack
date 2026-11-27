<script setup>
import { useAvisosStore } from '@/stores/avisos'

const store = useAvisosStore()
</script>

<template>
  <div class="avisos">
    <TransitionGroup name="aviso">
      <div
        v-for="a in store.avisos"
        :key="a.id"
        class="alert alert-dismissible shadow-sm mb-2"
        :class="`alert-${a.tipo}`"
        role="alert"
      >
        <i class="bi me-1" :class="a.tipo === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle'"></i>
        {{ a.mensaje }}
        <button type="button" class="btn-close" aria-label="Cerrar" @click="store.cerrar(a.id)"></button>
      </div>
    </TransitionGroup>
  </div>
</template>
