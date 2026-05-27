<?php

$conn = DB::getConnection();

if (isset($_GET['id'])) {

    $id = (int)$_GET['id'];

    $row = $conn->query("SELECT surname FROM clients WHERE id=$id")->fetch_assoc();

    $conn->query("DELETE FROM clients WHERE id=$id");

    echo "<div class='success'>
            Клиент {$row['surname']} удалён
          </div>";
}

$res = $conn->query("SELECT * FROM clients");

echo "<h2>Удаление клиентов</h2>";

while ($row = $res->fetch_assoc()) {
    echo "<a href='?page=delete&id={$row['id']}'>
            {$row['surname']} {$row['name']}
          </a><br>";
}