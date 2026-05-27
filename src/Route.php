<?php

require_once 'Controllers/MainController.php';
require_once 'Controllers/ArticlesController.php';

class Route
{
    public static function route(string $route)
    {
        $parts = explode('/', trim($route, '/'));

        if ($route === '') {
            (new MainController())->home();
            return;
        }

        if ($parts[0] === 'hello') {
            (new MainController())->sayHello($parts[1] ?? 'Гость');
            return;
        }

        if ($parts[0] === 'bye') {
            (new MainController())->sayBye($parts[1] ?? 'Гость');
            return;
        }

        if ($parts[0] === 'article') {
            (new ArticlesController())->show((int)$parts[1]);
            return;
        }

        echo '404';
    }
}