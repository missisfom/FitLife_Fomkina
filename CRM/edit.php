<?php

$conn = DB::getConnection();

$id = $_GET['id'] ?? null;

if ($id && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $conn->prepare("
        UPDATE clients
        SET surname=?, name=?, lastname=?, gender=?, birth_date=?, phone=?, address=?, email=?, comment=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "sssssssssi",
        $_POST['surname'],
        $_POST['name'],
        $_POST['lastname'],
        $_POST['gender'],
        $_POST['birth_date'],
        $_POST['phone'],
        $_POST['address'],
        $_POST['email'],
        $_POST['comment'],
        $id
    );

    $stmt->execute();
}

$list = $conn->query("SELECT * FROM clients ORDER BY surname");
$current = null;

if ($id) {
    $current = $conn->query("SELECT * FROM clients WHERE id=$id")->fetch_assoc();
}
?>

    <h2>✏️ Редактирование</h2>

    <div>
        <?php while ($row = $list->fetch_assoc()): ?>
            <a href="?page=edit&id=<?= $row['id'] ?>">
                <?= $row['surname'] . ' ' . $row['name'] ?>
            </a><br>
        <?php endwhile; ?>
    </div>

<?php if ($current): ?>

    <form method="post">

        <input name="surname" value="<?= $current['surname'] ?>">
        <input name="name" value="<?= $current['name'] ?>">
        <input name="lastname" value="<?= $current['lastname'] ?>">
        <input name="phone" value="<?= $current['phone'] ?>">
        <input name="email" value="<?= $current['email'] ?>">

        <button type="submit">Обновить</button>

    </form>

<?php endif; ?>