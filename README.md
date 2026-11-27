# HairSalonProject

Aplicación web de peluquería y spa construida con PHP, JavaScript, CSS y MySQL.

Incluye sitio público, gestión administrativa, cuentas de clientes, verificación de correo, servicios, categorías, equipo, reseñas y configuración dinámica del sitio.

## Inicio rápido

1. Instala el proyecto dentro de `C:\xampp\htdocs\peluqueria`.
2. Crea la base de datos `bd_hair_salon` en MySQL/MariaDB.
3. Importa las tablas del proyecto y ejecuta las migraciones de `database/migrations/`.
4. Arranca Apache y MySQL desde XAMPP.
5. Abre `http://localhost/peluqueria/`.

## Configuración

- La conexión se configura en `php/config/conection.php`.
- La URL pública se puede definir mediante `APP_URL`.
- SMTP se configura mediante las variables `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASSWORD`, `MAIL_FROM` y `MAIL_FROM_NAME`.
- Las credenciales locales pueden mantenerse en `php/config/mail.local.php`, que está excluido por Git. No guardes contraseñas reales en archivos versionados.

## Documentación

Consulta la [Wiki del proyecto](./wiki/README.md) para conocer la arquitectura, los módulos, las rutas y los flujos.
