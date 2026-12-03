# Agenda de contactos – Front-End (Vue 3)

Front-End desacoplado en **Vue 3** (Composition API con `<script setup>`), **Vue Router**, **Pinia** y **Bootstrap 5**. Consume por HTTP el API PHP de la carpeta [`/backend`](../backend).

Publicado en GitHub Pages: https://humberto-fonseca.github.io/agenda-fullstack/

## Configuración del API

La URL del Back-End **no está en el código**: se lee de `public/config.json`.

```json
{
    "API_URL": "https://equipo1.free.nf/api"
}
```

`src/config/api.js` hace `fetch('./config.json')` (sin caché) la primera vez que se necesita y guarda el valor en memoria. Todas las peticiones pasan por `src/services/http.js`, que antepone esa URL.

### Conectar con el Back-End de otro equipo (sin recompilar)

1. En GitHub, abrir la rama **`gh-pages`** de este repositorio → `config.json` → editar.
2. Cambiar `API_URL` y guardar (commit).
3. Esperar ~1 minuto a que GitHub Pages publique y recargar el navegador.

No se recompila ni se modifica ningún otro archivo.

## Rutas

| Ruta | Vista | Protegida |
|---|---|---|
| `/` | Inicio | – |
| `/login` | Inicio de sesión | – |
| `/registro` | Registro con foto | – |
| `/agenda` | Lista y búsqueda de contactos | ✔ |
| `/agenda/crear` | Crear contacto | ✔ |
| `/agenda/:id` | Detalle del contacto | ✔ |
| `/agenda/:id/editar` | Editar contacto | ✔ |
| `/perfil` | Perfil del usuario | ✔ |

Se usa `createWebHashHistory` (las URLs llevan `#/`), así recargar cualquier ruta en GitHub Pages no da 404.

## Autenticación

- `stores/auth.js` (Pinia) guarda el `token` y el `usuario` que devuelve `auth/login.php`.
- `services/http.js` agrega `Authorization: Bearer TOKEN` a cada petición.
- El guard del router (`router/index.js`) manda a `/login` si una ruta protegida no tiene token.
- Si el servidor responde 401 (token inválido o expirado) se limpia la sesión y se vuelve al login.

## Estructura

```
public/config.json         URL del API
src/config/api.js          lectura de config.json
src/services/http.js       fetch con token, JSON o multipart/form-data
src/stores/                auth.js · contactos.js · avisos.js (Pinia)
src/router/index.js        rutas y protección
src/views/                 Home · Login · Registro · Agenda · DetalleContacto · CrearContacto · EditarContacto · Perfil
src/components/            NavBar · AlertaGlobal · ContactoForm · ImagenInput · ConfirmarModal
src/utils/                 validaciones.js · texto.js
src/assets/css/main.css    estilos propios
```

## Desarrollo

```bash
npm install
npm run dev       # http://localhost:5173
npm run build     # genera dist/
npm run deploy    # build + publica dist/ en la rama gh-pages del monorepo
```

## Equipo

- Humberto Fonseca – estructura del proyecto, configuración del API, cliente HTTP, store de autenticación, login y registro.
- José Jafeth González López – store y vistas de contactos (listado, búsqueda, crear, editar, eliminar).
- Roberto Trapella Gutiérrez – router y protección de rutas, layout, avisos, imágenes, perfil, estilos y publicación.
