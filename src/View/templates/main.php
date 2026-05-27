<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'FitLife' ?></title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body>

<?php include __DIR__ . '/menu.php'; ?>

<div class="container">

    <?= $content ?? '' ?>

</div>

</body>
</html>