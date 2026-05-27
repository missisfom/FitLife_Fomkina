<?php

$conn = DB::getConnection();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $conn->prepare("
        INSERT INTO clients (surname, name, lastname, gender, birth_date, phone, address, email, comment)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssssss",
        $_POST['surname'],
        $_POST['name'],
        $_POST['lastname'],
        $_POST['gender'],
        $_POST['birth_date'],
        $_POST['phone'],
        $_POST['address'],
        $_POST['email'],
        $_POST['comment']
    );

    if ($stmt->execute()) {
        $message = "<div class='success'>Клиент добавлен</div>";
    } else {
        $message = "<div class='error'>Ошибка добавления</div>";
    }
}
?>

<h2>➕ Добавить клиента</h2>

<?= $message ?>

<form method="post">

    <label>Фамилия</label>
    <input name="surname">

    <label>Имя</label>
    <input name="name">

    <label>Отчество</label>
    <input name="lastname">

    <label>Пол</label>
    <select name="gender">
        <option>мужской</option>
        <option>женский</option>
    </select>

    <label>Дата рождения</label>
    <input type="date" name="birth_date">

    <label>Телефон</label>
    <input name="phone">

    <label>Адрес</label>
    <input name="address">

    <label>Email</label>
    <input name="email">

    <label>Комментарий</label>
    <textarea name="comment"></textarea>

    <button type="submit">Сохранить</button>

</form>