<?php

$route = $_GET['route'] ?? '';

function isActive($current, $target)
{
    return $current === $target ? 'active' : '';
}
?>

<nav class="menu">

    <a class="<?= isActive($route, '') ?>"
       href="/">

        Главная
    </a>

    <a class="<?= str_starts_with($route, 'hello') ? 'active' : '' ?>"
       href="?route=hello/Иван">

        Приветствие
    </a>

    <a class="<?= str_starts_with($route, 'bye') ? 'active' : '' ?>"
       href="?route=bye/Иван">

        Прощание
    </a>

    <a class="<?= str_starts_with($route, 'article') ? 'active' : '' ?>"
       href="?route=article/1">

        Статья
    </a>

    <a class="<?= isActive($route, 'feedback') ? 'active' : '' ?>"
       href="feedback.php">

        Feedback
    </a>

    <a class="<?= isActive($route, 'headers') ? 'active' : '' ?>"
       href="headers.php">

        Headers
    </a>

    <a class="<?= isActive($route,'CRM') ? 'active' : ''?>"
        href="CRM.php">
        CRM (Клиенты)
    </a>

</nav>