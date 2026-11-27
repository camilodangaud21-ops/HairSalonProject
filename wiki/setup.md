# Instalación y configuración

## Requisitos

- XAMPP con Apache y PHP.
- MySQL o MariaDB.
- Acceso a un servidor SMTP si se requiere enviar correos.

## Instalación local

1. Ubica el proyecto en `C:\xampp\htdocs\peluqueria`.
2. Crea la base `bd_hair_salon`.
3. Ejecuta las migraciones:
   - `database/migrations/001_email_verification.sql`
   - `database/migrations/002_email_verification_resend_cooldown.sql`
4. Importa o crea las tablas principales del salón si aún no existen.
5. Configura la conexión en `php/config/conection.php`.
6. Arranca Apache y MySQL.
7. Abre `http://localhost/peluqueria/`.

## URL de la aplicación

`php/config/app.php` detecta automáticamente el host y la carpeta. Para desplegar con HTTPS o un dominio público, define `APP_URL`.

Ejemplo:

```text
APP_URL=https://tudominio.com
```

## Base de datos

Configuración predeterminada:

- Host: `localhost`
- Usuario: `root`
- Contraseña: vacía
- Base de datos: `bd_hair_salon`

No uses estas credenciales predeterminadas fuera de un entorno local.

## SMTP

Configura estas variables:

- `SMTP_HOST`
- `SMTP_PORT`
- `SMTP_USER`
- `SMTP_PASSWORD`
- `MAIL_FROM`
- `MAIL_FROM_NAME`
- `APP_URL`

En Windows/XAMPP puedes usar variables de entorno del sistema o del servicio Apache. No guardes credenciales reales en archivos versionados.
