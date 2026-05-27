<?php
require_once __DIR__ . '/../DB.php';

$page = $_GET['page'] ?? 'view';

include 'menu.php';

echo '<div class="container">';

switch ($page) {
    case 'add':
        include 'add.php';
        break;

    case 'edit':
        include 'edit.php';
        break;

    case 'delete':
        include 'delete.php';
        break;

    default:
        include 'viewer.php';
        break;
}

echo '</div>';