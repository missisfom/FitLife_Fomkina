<?php
ob_start();
?>

    <div class="hero mini dark">

        <h1>Пока, <?= $message ?? 'друг' ?></h1>

        <p>Возвращайся, чтобы продолжить тренировки 💪</p>

        <a class="btn primary mt-20" href="/">
            На главную
        </a>

    </div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../templates/main.php';
?>