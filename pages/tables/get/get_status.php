<?php

require '../connectdatabase.php';

try {
    $stmt = $conn->query("SELECT s.statusID, s.status FROM status.s WHERE is_active = 1 ORDER BY s.status");
    $departments = $stmt->fetchAll();
    echo json_encode($departments);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
