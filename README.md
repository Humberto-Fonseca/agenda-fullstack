# Agenda de Contactos Full Stack

**Proyecto Final · Programación Web**

Aplicación web Full Stack desacoplada: un Front-End en **Vue 3** que consume, mediante peticiones HTTP, un **API en PHP nativo** con **PDO** y **MySQL/MariaDB**. Incluye autenticación con token propietario (con expiración guardada en la base de datos), CRUD completo de contactos, subida de imágenes y aislamiento de datos por usuario.

## Integrantes y roles

| Integrante | Rol |
|---|---|
| Humberto Fonseca Morales | Infraestructura y autenticación: conexión PDO, CORS, validación del token, login/registro/logout, cliente HTTP, configuración del API (`config.json`) y publicación del Back-End |
| José Jafeth González López | Contactos: endpoints del CRUD (`listar`, `detalle`, `crear`, `actualizar`, `eliminar`), validaciones, store de contactos y vistas de listado, detalle, creación y edición |
| Roberto Trapella Gutiérrez | Imágenes, perfil y Front-End general: subida de imágenes, perfil y edición, router y protección de rutas, diseño, mensajes, documentación y publicación en GitHub Pages |

## Enlaces

| | URL |
|---|---|
| Front-End (GitHub Pages) | https://humberto-fonseca.github.io/agenda-fullstack/ |
| Back-End (AlwaysData) | https://fonsequiniaxd.alwaysdata.net/api |
| Repositorio | https://github.com/Humberto-Fonseca/agenda-fullstack |

## Estructura del monorepo

```
/frontend   Vue 3 (Composition API + <script setup>), Vue Router, Pinia, Bootstrap 5  → GitHub Pages
/backend    API en PHP 8 + PDO + MySQL/MariaDB (carpeta /backend/api)               → AlwaysData
README.md   este documento
```

Cada carpeta tiene su propio README con los detalles técnicos.

## Contrato del API (resumen)

| Método | Endpoint | Envío |
|---|---|---|
| POST | `/api/auth/login.php` | JSON `nombre_de_usuario`, `password` → `token`, `usuario` |
| POST | `/api/auth/registrar.php` | multipart `nombre_de_usuario`, `password`, `foto` (opc.) |
| GET | `/api/auth/perfil.php` | Token → `data` |
| POST | `/api/auth/editar.php` | multipart `nombre_de_usuario`, `password` (opc.), `foto` (opc.) |
| POST | `/api/auth/logout.php` | Token |
| GET | `/api/contactos/listar.php` | Token → `data: [...]` |
| GET | `/api/contactos/detalle.php?id=` | Token → `data: {...}` |
| POST | `/api/contactos/crear.php` | multipart `nombre`, `telefono`, `foto` (oblig.); `apellido`, `email`, `direccion`, `notas` |
| POST | `/api/contactos/actualizar.php` | multipart `id`, `nombre`, `telefono` (oblig.); resto opcional |
| POST | `/api/contactos/eliminar.php` | JSON `id` |

Todas las respuestas tienen la forma `{ "success": true|false, "message": "..." }` y las peticiones protegidas envían `Authorization: Bearer TOKEN`.

## Interoperabilidad

El Front-End lee la URL del API de `frontend/public/config.json` (publicado como `./config.json`). Para conectarlo al Back-End de otro equipo basta con editar ese archivo en la rama **`gh-pages`** y recargar el navegador; no se recompila ni se modifica código fuente.

```json
{ "API_URL": "https://otro-equipo.alwaysdata.net/api" }
```
