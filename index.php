<?php

require_once  'src/Route.php';

$route = $_GET['route'] ?? '';

Route::route($route);
