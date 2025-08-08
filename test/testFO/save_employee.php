<?php
require 'db.php';

$name = $_POST['name'] ?? '';
$department_id = $_POST['department_id'] ?? null;

if ($name && $department_id) {
    $stmt = $pdo->prepare("INSERT INTO employeesttt (name, department_id) VALUES (?, ?)");
    $stmt->execute([$name, $department_id]);
    echo "success";
} else {
    echo "error";
}
?>
