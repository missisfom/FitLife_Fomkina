<?php
ob_start();
?>

    <div class="hero">

        <div class="hero-content">

            <h1>FitLife</h1>

            <p>
                Фитнес-платформа для отслеживания прогресса,
                статей о тренировках и развития здорового образа жизни
            </p>

            <div class="hero-buttons">

                <a href="?route=hello/Гость" class="btn primary">
                    Начать
                </a>

                <a href="?route=article/1" class="btn secondary">
                    Читать статьи
                </a>

            </div>

        </div>

    </div>

    <div class="section">

        <h2>Почему FitLife</h2>

        <div class="grid">

            <div class="card">
                <h3>📊 Прогресс</h3>
                <p>Отслеживай развитие тренировок и результатов</p>
            </div>

            <div class="card">
                <h3>🧠 Знания</h3>
                <p>Полезные статьи о тренировках и питании</p>
            </div>

            <div class="card">
                <h3>⚡ Удобство</h3>
                <p>Быстрая навигация и простой интерфейс</p>
            </div>

        </div>

    </div>

    <div class="section dark">

        <h2>Начни менять себя уже сегодня</h2>

        <p>Маленькие шаги каждый день дают большие результаты</p>

        <a href="?route=bye/Спортсмен" class="btn primary">
            Вперёд
        </a>

    </div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../templates/main.php';
?>