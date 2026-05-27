<?php
$page = $_GET['page'] ?? 'view';

function active($p, $c) {
    return $p === $c ? 'active' : '';
}
?>

<div class="menu">

    <a class="<?= active($page,'view') ?>" href="?page=view">
        📊 Клиенты
    </a>

    <a class="<?= active($page,'add') ?>" href="?page=add">
        ➕ Добавить
    </a>

    <a class="<?= active($page,'edit') ?>" href="?page=edit">
        ✏️ Редактировать
    </a>

    <a class="<?= active($page,'delete') ?>" href="?page=delete">
        ❌ Удалить
    </a>

    <a href="../">
        🏠 FitLife
    </a>

</div>