<?php
require_once __DIR__ . '/_guard.php';
require_once __DIR__ . '/../php/config/users_crud.php';

$crud = new users_crud();
$profileMessage = '';
$profileMessageType = '';

if (empty($_SESSION['profile_csrf'])) {
    $_SESSION['profile_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['profile_csrf'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim((string)($_POST['first_name'] ?? ''));
    $lastName = trim((string)($_POST['last_name'] ?? ''));
    $submittedCsrf = (string)($_POST['csrf_token'] ?? '');

    if (!hash_equals($csrfToken, $submittedCsrf)) {
        $profileMessage = 'La sesión del formulario expiró. Recarga la página e inténtalo nuevamente.';
        $profileMessageType = 'error';
    } elseif (mb_strlen($firstName) < 2 || mb_strlen($lastName) < 2) {
        $profileMessage = 'El nombre y el apellido deben tener al menos 2 caracteres.';
        $profileMessageType = 'error';
    } elseif (mb_strlen($firstName) > 50 || mb_strlen($lastName) > 50) {
        $profileMessage = 'El nombre y el apellido no pueden superar 50 caracteres.';
        $profileMessageType = 'error';
    } elseif ($crud->updateProfile((int)$user['id'], $firstName, $lastName)) {
        $_SESSION['user']['first_name'] = $firstName;
        $_SESSION['user']['last_name'] = $lastName;
        $user = $_SESSION['user'];
        $_SESSION['profile_csrf'] = bin2hex(random_bytes(32));
        $csrfToken = $_SESSION['profile_csrf'];
        $profileMessage = 'Tus datos personales fueron actualizados.';
        $profileMessageType = 'success';
    } else {
        $profileMessage = 'No se pudo actualizar tu perfil. Inténtalo nuevamente.';
        $profileMessageType = 'error';
    }
}

$fresh = $crud->getById((int)$user['id']);
if ($fresh) {
    $user = array_merge($user, $fresh);
}

$firstName = $user['first_name'] ?? '';
$lastName = $user['last_name'] ?? '';
$fullName = trim($firstName . ' ' . $lastName);
$initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
$escapedFirstName = htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8');
$escapedLastName = htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8');
$escapedFullName = htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8');
$escapedEmail = htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Mi perfil</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/client.css">
</head>
<body>
<?php require __DIR__ . '/_sidebar.php'; ?>
<main class="client-page">
    <h1>Mi perfil</h1>
    <p class="client-page-subtitle">Administra tus datos personales.</p>

    <?php if ($profileMessage !== ''): ?>
        <div class="profile-message <?= $profileMessageType === 'success' ? 'success' : 'error' ?>" role="status">
            <?= htmlspecialchars($profileMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <section class="client-card">
        <div class="client-profile-hero">
            <span class="client-avatar client-avatar-xl"><?= htmlspecialchars(strtoupper($initials), ENT_QUOTES, 'UTF-8') ?></span>
            <div><strong><?= $escapedFullName ?></strong><small>✓ Correo verificado</small></div>
        </div>
    </section>

    <section class="client-card">
        <h2>Información personal</h2>
        <form class="client-form" method="post" action="profile.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="client-grid">
                <div>
                    <label for="first_name">Nombre</label>
                    <input id="first_name" name="first_name" value="<?= $escapedFirstName ?>" maxlength="50" autocomplete="given-name" required>
                </div>
                <div>
                    <label for="last_name">Apellido</label>
                    <input id="last_name" name="last_name" value="<?= $escapedLastName ?>" maxlength="50" autocomplete="family-name" required>
                </div>
            </div>
            <div>
                <label for="email">Correo electrónico</label>
                <input id="email" value="<?= $escapedEmail ?>" readonly>
            </div>
            <button class="btn-reservar" type="submit">Guardar cambios</button>
        </form>
    </section>
</main>
<script src="../js/client.js"></script>
</body>
</html>