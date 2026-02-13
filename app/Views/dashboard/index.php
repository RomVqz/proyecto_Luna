<?php
$title = 'Panel de control';
$userName = Core\Session::get('user_name', 'Usuario');
$content = ob_start();
?>
<h1>Bienvenido, <?= Core\View::e($userName) ?></h1>
<p><a href="/logout">Cerrar sesión</a></p>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
