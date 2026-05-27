<?php
ob_start();
?>

    <div class="hero mini">

        <h1>Привет, <?= $message ?? 'Гость' ?></h1>

        <p>Добро пожаловать в FitLife — твой фитнес-портал</p>

        <a class="btn primary mt-20" href="/">
            На главную
        </a>

    </div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../templates/main.php';
?>