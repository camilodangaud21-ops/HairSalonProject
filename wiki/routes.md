# Rutas y módulos

## Páginas públicas

| Ruta | Propósito |
|---|---|
| `index.php` | Página principal, servicios, equipo y reseñas |
| `php/auth/verify_email.php` | Verifica el correo de una cuenta |

## Cuentas de clientes

| Ruta | Propósito |
|---|---|
| `client/profile.php` | Ver y actualizar nombre y apellido |
| `client/reservations.php` | Página de reservas del cliente |
| `client/calendar.php` | Vista de horario |
| `client/reviews.php` | Reseñas del cliente |
| `client/account.php` | Opciones de cuenta y seguridad |

Todas estas rutas requieren una sesión con el rol `client`.

## Administración

`admin/pages/dashboard.php` requiere el rol `admin` y administra:

- Servicios.
- Categorías.
- Miembros del equipo.
- Reseñas.
- Configuración del sitio.
- Imágenes subidas.

## Autenticación

| Ruta | Propósito |
|---|---|
| `php/auth/login.php` | Inicio de sesión JSON |
| `php/auth/register.php` | Registro y envío de verificación |
| `php/auth/resend_verification.php` | Reenvío con límite de tiempo |
| `php/auth/logout.php` | Destrucción segura de sesión |

## APIs

| Archivo | Recursos |
|---|---|
| `php/api/services_api.php` | Servicios |
| `php/api/categories_api.php` | Categorías |
| `php/api/team_api.php` | Equipo |
| `php/api/reviews_api.php` | Reseñas |
| `php/api/settings_api.php` | Configuración |
| `php/api/upload_api.php` | Archivos e imágenes |
