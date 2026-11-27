<script setup>
import NavBar from '@/components/NavBar.vue'
import AlertaGlobal from '@/components/AlertaGlobal.vue'
</script>

<template>
  <NavBar />
  <AlertaGlobal />
  <main class="container py-4 flex-grow-1">
    <RouterView />
  </main>
  <footer class="pie text-center py-3">
    Agenda de contactos · Vue 3 + PHP + MySQL
  </footer>
</template>
