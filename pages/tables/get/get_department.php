<?php

require '../connectdatabase.php';

try {
    $stmt = $conn->query("SELECT id, username FROM usersanddepartment WHERE is_active = 1 ORDER BY id");
    $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'data' => $departments
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>
