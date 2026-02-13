# Plataforma de Firma Digital de Avisos de Privacidad con QR

Fase 1: Fundación del sistema. PHP 8.2, MVC propio, MySQL 8+, PDO.

## Requisitos

- PHP 8.2+
- MySQL 8+
- Composer
- Apache (mod_rewrite) o Nginx

## Instalación

1. Clonar o copiar el proyecto.

2. Instalar dependencias:
   ```bash
   composer install
   ```

3. Copiar entorno y configurar:
   ```bash
   cp .env.example .env
   ```
   Editar `.env`:
   - `APP_KEY`: al menos 32 caracteres (ej. `openssl rand -hex 32`).
   - `DB_*`: credenciales de MySQL.

4. Crear base de datos y aplicar schema:
   ```bash
   mysql -u root -p < database/migrations/001_schema.sql
   ```

5. Crear usuario admin inicial (ejecutar una vez):
   ```bash
   php database/seeds/01_admin.php admin@ejemplo.com "TuContraseñaSegura"
   ```

6. Configurar el servidor web con **document root** en `public/`.

   **Apache**: asegurar que `mod_rewrite` está activo. El archivo `public/.htaccess` reescribe todas las peticiones a `index.php`.

   **Nginx** (ejemplo):
   ```nginx
   root /ruta/a/proyecto_Luna/public;
   index index.php;
   location / {
       try_files $uri $uri/ /index.php?$query_string;
   }
   location ~ \.php$ {
       fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
       fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
       include fastcgi_params;
   }
   ```

## Uso

- **Login**: `/login`
- **Dashboard** (tras login): `/`
- **Logout**: `/logout`

La carpeta `storage/` no debe ser accesible por URL (logs y futuros uploads).

## Subir a GitHub

1. Crear un repositorio nuevo en GitHub (sin README ni .gitignore).
2. Configurar la URL del remoto (reemplaza `TU_USUARIO` por tu usuario de GitHub):
   ```bash
   git remote set-url origin https://github.com/TU_USUARIO/proyecto_Luna.git
   ```
   Si aun no tienes `origin`: `git remote add origin https://github.com/TU_USUARIO/proyecto_Luna.git`
3. Subir la rama `main`:
   ```bash
   git push -u origin main
   ```
   Con SSH: `git@github.com:TU_USUARIO/proyecto_Luna.git`

## Estructura

- `public/`: document root; `index.php` es el front controller.
- `app/`: controladores, modelos, vistas, middleware.
- `config/`: configuración (app, base de datos, rutas).
- `core/`: bootstrap, router, request/response, sesión, CSRF, PDO, etc.
- `database/`: migraciones y seeds.
- `storage/`: logs y uploads (no público).
