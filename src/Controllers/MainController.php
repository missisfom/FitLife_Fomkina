<?php

class MainController
{
    public function home()
    {
        $title = 'Главная';

        include 'src/View/main/home.php';
    }

    public function sayHello(string $name)
    {
        $title = 'Страница приветствия';

        $message = "Привет, $name";

        include 'src/View/main/hello.php';
    }

    public function sayBye(string $name)
    {
        $title = 'Страница прощания';

        $message = "Пока, $name";

        include 'src/View/main/bye.php';
    }
}