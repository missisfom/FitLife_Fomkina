<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Обратная связь</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header class="header">

    <h1>
        Всегда поможем!
    </h1>

</header>

<main>

    <form
        action="https://httpbin.org/post"
        method="POST"
        class="feedback-form">

        <h2>Форма обратной связи</h2>

        <input
            type="text"
            name="username"
            placeholder="Имя пользователя"
            required>

        <input
            type="email"
            name="email"
            placeholder="E-mail пользователя"
            required>

        <select name="type">

            <option value="Жалоба">
                Жалоба
            </option>

            <option value="Предложение">
                Предложение
            </option>

            <option value="Благодарность">
                Благодарность
            </option>

        </select>

        <textarea
            name="message"
            placeholder="Текст обращения"></textarea>

        <div class="checkboxes">

            <label>
                <input
                    type="checkbox"
                    name="answer[]"
                    value="sms">

                SMS
            </label>

            <label>
                <input
                    type="checkbox"
                    name="answer[]"
                    value="email">

                E-mail
            </label>

        </div>

        <button type="submit">
            Отправить
        </button>

        <a href="headers.php" class="btn secondary mt-20" style="color: #1e40af">
            Далее →
        </a>

    </form>

    <a class="btn primary mt-20" href="/">
        На главную
    </a>

</main>

<footer>

   Фомкина Валерия Дмитриевна - 257–321

</footer>

</body>
</html>