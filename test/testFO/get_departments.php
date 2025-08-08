<?php
require 'db.php';

try {
    $stmt = $pdo->query("SELECT id, name FROM departmentsttt ORDER BY name");
    $departments = $stmt->fetchAll();
    echo json_encode($departments);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
