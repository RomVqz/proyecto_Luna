<?php
$title = 'Iniciar sesión';
$content = ob_start();
?>
<h1>Iniciar sesión</h1>
<?php if (!empty($error)): ?>
    <p role="alert"><?= Core\View::e($error) ?></p>
<?php endif; ?>
<form method="post" action="/login">
    <input type="hidden" name="csrf_token" value="<?= Core\View::e($csrfToken ?? '') ?>">
    <label for="email">Correo electrónico</label>
    <input type="email" id="email" name="email" required maxlength="255" autocomplete="email">
    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required minlength="8" autocomplete="current-password">
    <button type="submit">Entrar</button>
</form>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
