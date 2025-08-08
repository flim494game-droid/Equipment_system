<?php
require 'db.php'; // เชื่อมต่อ PDO

$sql = "SELECT name, email, position, salary FROM employees ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$data = "";
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $data .= "<tr>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['position']}</td>
                <td>{$row['salary']}</td>
              </tr>";
}
echo $data;
