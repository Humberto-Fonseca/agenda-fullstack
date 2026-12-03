import { createRouter, createWebHashHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

import HomeView from '@/views/HomeView.vue'
import LoginView from '@/views/LoginView.vue'
import RegistroView from '@/views/RegistroView.vue'
import AgendaView from '@/views/AgendaView.vue'
import CrearContactoView from '@/views/CrearContactoView.vue'
import DetalleContactoView from '@/views/DetalleContactoView.vue'
import EditarContactoView from '@/views/EditarContactoView.vue'
import PerfilView from '@/views/PerfilView.vue'

// Hash history (#/ruta): GitHub Pages no tiene reescritura de URLs,
// así que recargar en cualquier ruta sigue funcionando.
const router = createRouter({
  history: createWebHashHistory(),
  routes: [
    { path: '/', name: 'home', component: HomeView },
    { path: '/login', name: 'login', component: LoginView, meta: { invitado: true } },
    { path: '/registro', name: 'registro', component: RegistroView, meta: { invitado: true } },
    { path: '/agenda', name: 'agenda', component: AgendaView, meta: { requiereAuth: true } },
    { path: '/agenda/crear', name: 'crear', component: CrearContactoView, meta: { requiereAuth: true } },
    { path: '/agenda/:id(\\d+)', name: 'detalle', component: DetalleContactoView, meta: { requiereAuth: true } },
    { path: '/agenda/:id(\\d+)/editar', name: 'editar', component: EditarContactoView, meta: { requiereAuth: true } },
    { path: '/perfil', name: 'perfil', component: PerfilView, meta: { requiereAuth: true } },
    { path: '/:pathMatch(.*)*', redirect: '/' },
  ],
})

// Protección de rutas: sin token no se entra a la agenda ni al perfil.
router.beforeEach((to) => {
  const auth = useAuthStore()
  if (to.meta.requiereAuth && !auth.autenticado) {
    return { name: 'login', query: { redirect: to.fullPath } }
  }
  if (to.meta.invitado && auth.autenticado) {
    return { name: 'agenda' }
  }
})

export default router
