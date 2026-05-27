<?php

ob_start();
?>

    <h1>
        <?= $article['title'] ?>
    </h1>

    <p>
        Автор:
        <?= $author['nickname'] ?>
    </p>

    <p>
        <?= $article['text'] ?>
    </p>

<?php

$content = ob_get_clean();

include __DIR__ . '/../templates/main.php';