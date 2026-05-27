<?php

$headers = get_headers(
    'https://httpbin.org'
);
?>

    <!DOCTYPE html>
    <html lang="ru">

<head>
    <meta charset="UTF-8">

    <title>
        Заголовки
    </title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header class="header">

    <h1>
        Рады помочь с дополнительной информацией!
    </h1>

</header>

<main>

    <h2>
        Результат get_headers
    </h2>

    <textarea rows="15" cols="100">

<?php

foreach ($headers as $header) {
    echo $header . PHP_EOL;
}

?>

</textarea>

    <a class="btn primary mt-20" href="/">
        На главную
    </a>

</main>

<footer>
    Фомкина Валерия Дмитриевна - 257–321
</footer>

</body>
    </html>
