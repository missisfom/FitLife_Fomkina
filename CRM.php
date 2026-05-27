<?php

require_once __DIR__ . '/src/DB.php';

?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>FitLife CRM</title>
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>

<?php include __DIR__ . '/CRM/menuCRM.php'; ?>

<div class="container">

    <div class="hero mini">
        <h1>🏋️ FitLife CRM</h1>
        <p>Управление клиентами фитнес-платформы</p>

        <a class="btn primary mt-20" href="?page=view">
            Перейти к клиентам
        </a>
    </div>

    <hr style="margin:30px 0; border:1px solid #e5e7eb;">

    <?php
    $page = $_GET['page'] ?? 'view';

    switch ($page) {

        case 'add':
            include __DIR__ . '/CRM/add.php';
            break;

        case 'edit':
            include __DIR__ . '/CRM/edit.php';
            break;

        case 'delete':
            include __DIR__ . '/CRM/delete.php';
            break;

        default:
            include __DIR__ . '/CRM/viewer.php';
            break;
    }
    ?>

</div>

</body>
</html>