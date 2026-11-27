# Arquitectura

## Visión general

HairSalonProject es una aplicación web monolítica sin framework. PHP renderiza las páginas y expone APIs JSON; JavaScript consume esas APIs; CSS controla la interfaz; MySQL almacena la información.

```text
Navegador
  |
  +-- PHP y HTML: sitio público y páginas de cuenta/admin
  |
  +-- APIs PHP: servicios, categorías, equipo, reseñas y configuración
  |
  +-- Controllers: validación y reglas de aplicación
  |
  +-- CRUD: acceso a MySQL mediante mysqli
  |
  +-- Base de datos bd_hair_salon
```

## Tecnologías

- PHP 8.2 compatible.
- JavaScript sin framework.
- HTML generado desde PHP.
- CSS modular.
- MySQL/MariaDB mediante `mysqli`.
- Apache en XAMPP.
- Sesiones PHP con cookies HTTPOnly.
- SMTP manual para verificación de correo.

## Patrones principales

- `php/controllers/*` concentra validaciones y reglas.
- `php/config/*_crud.php` ejecuta consultas SQL.
- `php/models/*` define estructuras de datos del dominio.
- `php/api/*_api.php` procesa acciones públicas y administrativas.
- `client/*` contiene páginas privadas de clientes.
- `admin/pages/dashboard.php` contiene el panel administrativo.
- Los archivos JavaScript separados implementan la interacción por módulo.
