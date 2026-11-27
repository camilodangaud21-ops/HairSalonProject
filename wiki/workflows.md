# Flujos funcionales

## Registro

1. El usuario envía nombre, apellido, correo y contraseña.
2. PHP valida los datos y confirma que el correo no exista.
3. Se crea un token aleatorio de 32 bytes.
4. Solo se guarda en la base el hash SHA-256 del token.
5. El usuario recibe por SMTP un enlace con el token original.
6. El token caduca a los 30 minutos.

## Verificación de correo

1. `verify_email.php` valida el formato del token.
2. Busca el hash, la expiración y usuarios pendientes.
3. Usa una transacción y bloqueo para evitar verificaciones duplicadas.
4. Marca el correo como verificado y elimina el token.
5. Inicia una sesión autenticada para el usuario.

## Inicio de sesión

1. Se busca el correo.
2. Se verifica la contraseña con `password_verify`.
3. Se exige `email_verified = 1`.
4. Se regenera el identificador de sesión.
5. Se redirige al administrador o a la página principal.

## Perfil del cliente

1. El cliente abre `client/profile.php`.
2. PHP carga los datos actualizados desde la base.
3. El envío incluye un token CSRF.
4. Se validan nombre y apellido.
5. Se actualizan ambos campos y la sesión.

## Panel administrativo

Los módulos del panel usan APIs JSON con acciones como `allAdmin`, `create`, `update`, `toggleActive` y `delete`. Las acciones protegidas requieren una sesión con rol `admin`.
