<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? Core\View::e($title) : 'Plataforma Firma Digital' ?></title>
</head>
<body>
    <main>
        <?= $content ?? '' ?>
    </main>
</body>
</html>
