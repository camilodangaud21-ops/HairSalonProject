# Base de datos

La aplicación utiliza la base `bd_hair_salon`.

## Tablas principales

Las tablas existentes están relacionadas con:

- `users`
- `services`
- `categories`
- `team`
- `reviews`
- `site_settings`

## Usuarios

Campos relevantes:

- Datos personales.
- Correo.
- Contraseña cifrada con `password_hash`.
- Rol: `client` o `admin`.
- Estado de verificación de correo.
- Hash del token de verificación.
- Fecha de expiración del token.
- Último envío de correo de verificación.

## Migraciones

### `001_email_verification.sql`

Añade:

- `email_verified`
- `email_verification_token`
- `email_verification_expires`
- Índice sobre el token

### `002_email_verification_resend_cooldown.sql`

Añade:

- `email_verification_last_sent_at`

Ejecuta cada migración una sola vez. Antes de ejecutarlas en producción, realiza una copia de seguridad.
