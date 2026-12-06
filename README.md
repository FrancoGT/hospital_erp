# Hospital ERP

Gestión de personal y turnos hospitalarios.
CodeIgniter 4.7, PHP 8.4, MySQL 8.4, Vue.js 2.7 + axios y Docker Compose.

## Desplegar después de cada cambio

Con Docker Desktop iniciado, ejecuta en **CMD** o **PowerShell**, desde la carpeta del proyecto:

```cmd
docker compose up -d --build --force-recreate
```

Reconstruye la imagen y crea o reemplaza los contenedores de la aplicación y MySQL. Conserva los datos de la base. `esquema_db.sql` se importa automáticamente solo en la primera creación del volumen; modificar ese archivo no actualiza una base existente (para empezar de cero usa `.\rehacer-db.ps1`, que **borra** los datos).

Abre http://localhost:8080/login y recarga con **Ctrl+F5** para ver los cambios.

Usuarios iniciales (contraseña **admin**):

| Usuario  | Rol           | Menú                     |
|----------|---------------|--------------------------|
| `admin`  | Administrador | completo                 |
| `secret` | Secretaria    | maestro de turnos        |

MySQL queda expuesto en `localhost:3307` (base `apihospital`, usuario `hospital` / `hospital`).

Variables opcionales (archivo `.env` junto a `docker-compose.yml` o entorno): `APP_PORT`, `DB_PORT`, `DB_PASSWORD`, `DB_ROOT_PASSWORD`, `CI_ENVIRONMENT` (`development` muestra errores y la barra de depuración).

## Estructura

- `app/` – controladores, modelos, filtros y vistas (CodeIgniter 4).
- `public/` – punto de entrada (`index.php`) y recursos estáticos (`assets/`, `dist/`).
  - `assets/js/hospital.js` – configuración de axios (token CSRF) y componentes Vue comunes
    (`<modal-form>`, `<paginacion>`, `<campo-error>`, `<estado-tabla>`, mixin de listados).
  - `assets/css/hospital.css` – estilos propios sobre la plantilla.
  - Vue, axios y SweetAlert2 se sirven desde `assets/libs/` (sin CDN).

## Cómo funcionan las pantallas

Cada página se sirve por GET (cabecera, menú y un `<div>` que monta una instancia de Vue).
Los datos se piden y se guardan de forma asíncrona con axios contra endpoints JSON del
mismo controlador (`listar`, `guardar`, `eliminar`…). Las respuestas de error de validación
son `422` con `{mensaje, errores: {campo: texto}}`, que Vue muestra junto a cada campo.

CodeIgniter renueva el token CSRF en cada POST y lo devuelve en la cabecera `X-CSRF-Hash`;
`hospital.js` lo guarda para la siguiente petición, así que se pueden hacer varios guardados
seguidos sin recargar la página.
- `writable/` – logs, caché y sesiones.
- `esquema_db.sql` – esquema y datos iniciales.
- `_legacy_ci3/` – código original en CodeIgniter 3, solo como referencia (no se incluye en la imagen).
