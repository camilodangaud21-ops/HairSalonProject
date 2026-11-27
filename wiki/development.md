# Desarrollo y mantenimiento

## Convenciones

- PHP: archivos y clases en minúsculas o con nombres descriptivos existentes.
- JavaScript: módulos separados por área funcional.
- CSS: estilos globales en `css/base.css` y estilos por módulo.
- SQL: conservar migraciones incrementales en `database/migrations`.
- HTML: escapar siempre datos dinámicos con `htmlspecialchars`.

## Comprobación rápida

Desde PowerShell:

```powershell
Get-ChildItem -Recurse -Filter *.php |
  ForEach-Object { & C:\xampp\php\php.exe -l $_.FullName }
```

## Seguridad mínima

- No guardar contraseñas SMTP en Git.
- Usar consultas parametrizadas o escapar correctamente toda entrada SQL.
- Regenerar sesiones después del inicio de sesión.
- Validar el rol en acciones administrativas.
- Validar CSRF en formularios que cambien datos.
- Mantener cookies con HTTPOnly, `SameSite` y `Secure` detrás de HTTPS.
- No aceptar imágenes sin validar tipo, tamaño y nombre.

## Estado y áreas a continuar

Áreas visibles como pendientes:

- Cambio de correo electrónico.
- Cambio de contraseña.
- Cierre de sesión en todos los dispositivos.
- Eliminación de cuenta.
- Reservas y calendario reales.
- Enlaces sociales completos.
