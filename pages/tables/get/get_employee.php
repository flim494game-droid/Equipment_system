<?php
require '../connectdatabase.php';

$departmentID = $_GET['departmentID'] ?? '';

try {
    if ($departmentID !== '') {
        $stmt = $conn->prepare("SELECT employeeID, employeename FROM employee WHERE is_active = 1 AND departmentID = :dept ORDER BY employeename");
        $stmt->bindParam(':dept', $departmentID, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("SELECT employeeID, employeename FROM employee WHERE is_active = 1 ORDER BY employeename");
        $stmt->execute();
    }

    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'data' => $employees
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
