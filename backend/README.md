# Agenda de contactos – Back-End (PHP + PDO + MySQL)

API HTTP en PHP que responde en JSON. Implementa autenticación con **token propietario** (sin JWT ni sesiones PHP), CRUD de contactos por usuario y subida de imágenes.

Front-End: carpeta [`/frontend`](../frontend) · publicado en https://humberto-fonseca.github.io/agenda-fullstack/

API publicada: **https://fonsequiniaxd.alwaysdata.net/api** (hosting gratuito AlwaysData).

## Estructura

```
api/
├── auth/        login.php · registrar.php · perfil.php · editar.php · logout.php
├── contactos/   listar.php · detalle.php · crear.php · actualizar.php · eliminar.php · validacion.php
├── config/      database.php · cors.php · auth.php · helpers.php · upload.php · credenciales.example.php
├── uploads/     usuarios/ · contactos/
└── ping.php     prueba rápida del API y de la conexión a la base de datos
database.sql     tablas usuarios y contactos + usuario demo (admin / 123456)
```

## Instalación

1. Crear la base de datos e importar `database.sql` (phpMyAdmin → Importar).
2. Copiar `api/config/credenciales.example.php` como `api/config/credenciales.php` y llenar host, base, usuario y contraseña.
3. Subir la carpeta `api/` al servidor (en AlwaysData, dentro de `www/`).
4. Probar: `https://SU-DOMINIO/api/ping.php` debe responder `{"success":true,...}`.

> **Nota:** InfinityFree no sirve como Back-End para un Front-End en otro dominio: antes de ejecutar PHP responde con un reto JavaScript anti-bots (`aes.js`, cookie `__test`) que bloquea las peticiones `fetch` y el preflight CORS. Por eso se usa AlwaysData, que no tiene ese filtro.

Local: `php -S localhost:8000` dentro de la raíz del repo → `http://localhost:8000/api`.

## Autenticación

1. `POST /api/auth/login.php` con `{ "nombre_de_usuario", "password" }` → se valida con `password_verify()` y se genera `bin2hex(random_bytes(32))`, que se guarda en `usuarios.token` con `token_expiracion` = ahora + 24 h.
2. Las peticiones protegidas envían `Authorization: Bearer TOKEN`. `config/auth.php` lee el header, busca el token y verifica que no haya expirado.
3. `POST /api/auth/logout.php` borra el token.

## Endpoints

| Método | Endpoint | Token | Cuerpo / parámetros |
|---|---|---|---|
| POST | `/api/auth/login.php` | – | JSON `nombre_de_usuario`, `password` |
| POST | `/api/auth/registrar.php` | – | multipart `nombre_de_usuario`, `password`, `foto` (opcional) |
| GET | `/api/auth/perfil.php` | ✔ | – (responde en `data`) |
| POST | `/api/auth/editar.php` | ✔ | multipart `nombre_de_usuario`, `password`, `foto` (todos opcionales; `password_actual` opcional, se verifica si se envía) |
| POST | `/api/auth/logout.php` | ✔ | – |
| GET | `/api/contactos/listar.php` | ✔ | `?buscar=` opcional (responde en `data`) |
| GET | `/api/contactos/detalle.php?id=` | ✔ | – (responde en `data`) |
| POST | `/api/contactos/crear.php` | ✔ | multipart `nombre`*, `apellido`, `telefono`*, `email`, `direccion`, `notas`, `foto`* |
| POST | `/api/contactos/actualizar.php` | ✔ | multipart `id`* + campos de crear (`foto` opcional) |
| POST | `/api/contactos/eliminar.php` | ✔ | JSON `id` |

Todas las respuestas tienen la forma `{ "success": true|false, "message": "..." }`. El login agrega `token` y `usuario`; listado, detalle y perfil devuelven los datos en `data`. Las fotos se devuelven como URL completa.

## Seguridad

- Todas las consultas usan `prepare()` + `execute()`.
- Cada consulta de contactos filtra por `usuario_id` del token: un usuario no puede ver, editar ni borrar contactos de otro (responde 404).
- Salida sanitizada con `htmlspecialchars()`; entrada limpiada con `trim()` + `strip_tags()` y validada.
- Imágenes: se valida el tipo real con `finfo` (JPG, PNG, WEBP) y un máximo de 2 MB; se guardan con nombre aleatorio. `uploads/.htaccess` impide ejecutar scripts.
- `config/.htaccess` bloquea el acceso directo a la configuración; las credenciales no están en el repositorio.
- Los errores internos (por ejemplo de SQL) se registran en el log del servidor y el cliente solo recibe `{"success": false, "message": "Error interno del servidor..."}`.

## Equipo

- Humberto Fonseca – conexión PDO, CORS, validación de token, login, registro y logout.
- José Jafeth González López – CRUD de contactos y validaciones.
- Roberto Trapella Gutiérrez – subida de imágenes, perfil, configuración del servidor y documentación.
