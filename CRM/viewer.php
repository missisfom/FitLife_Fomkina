<?php

$conn = DB::getConnection();

$pageNum = isset($_GET['p']) ? (int)$_GET['p'] : 1;
$limit = 10;
$offset = ($pageNum - 1) * $limit;

$sort = $_GET['sort'] ?? 'id';

switch ($sort) {
    case 'surname':
        $order = "surname ASC";
        break;
    case 'birth':
        $order = "birth_date ASC";
        break;
    default:
        $order = "id ASC";
}

$total = $conn->query("SELECT COUNT(*) as c FROM clients")->fetch_assoc()['c'];
$pages = ceil($total / $limit);

$res = $conn->query("SELECT * FROM clients ORDER BY $order LIMIT $limit OFFSET $offset");

echo "<h2>👥 Клиенты FitLife</h2>";

echo "<table>";
echo "<tr>
        <th>Фамилия</th>
        <th>Имя</th>
        <th>Телефон</th>
        <th>Email</th>
      </tr>";

while ($row = $res->fetch_assoc()) {
    echo "<tr>
            <td>{$row['surname']}</td>
            <td>{$row['name']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['email']}</td>
          </tr>";
}

echo "</table>";

echo "<div class='pagination'>";

for ($i = 1; $i <= $pages; $i++) {
    echo "<a href='?page=view&p=$i&sort=$sort'>$i</a>";
}

echo "</div>";

echo "<div class='submenu'>
        <a href='?page=view&sort=id'>По добавлению</a>
        <a href='?page=view&sort=surname'>По фамилии</a>
        <a href='?page=view&sort=birth'>По дате рождения</a>
      </div>";