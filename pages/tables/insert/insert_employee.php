<?php
include '../connectdatabase.php';

header('Content-Type: application/json');

$data = $_POST;

function logActivity($conn, $userId, $action, $message, $assetId = null, $level = 'INFO') {
    $stmt = $conn->prepare("
        INSERT INTO activity_logs (user_id, action, asset_id, message, log_level)
        VALUES (:user_id, :action, :asset_id, :message, :log_level)
    ");
    $stmt->execute([
        ':user_id' => $userId,
        ':action' => $action,
        ':asset_id' => $assetId,
        ':message' => $message,
        ':log_level' => $level
    ]);
}

try {
    $departmentId = $data['departmentID'] ?? null;

    if (!$departmentId) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณาระบุรหัสแผนก']);
        exit;
    }

    // ตรวจสอบว่า departmentID มีอยู่จริง
    $check = $conn->prepare("SELECT COUNT(*) FROM usersanddepartment WHERE id = ?");
    $check->execute([$departmentId]);
    if ($check->fetchColumn() == 0) {
        var_dump($data);    
        echo json_encode(['status' => 'error', 'message' => 'ไม่พบแผนกที่เลือกในระบบ']);
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO employee (employeeNUM, employeename, departmentID)
        VALUES (:employeeNUM, :employeename, :departmentID)
    ");
    $stmt->bindParam(':employeeNUM', $data['employeeNUM']);
    $stmt->bindParam(':employeename', $data['employeename']);
    $stmt->bindParam(':departmentID', $departmentId, PDO::PARAM_INT);
    $stmt->execute();

    $userId = $_SESSION['id'] ?? null;
    if ($userId) {
        logActivity($conn, $userId, 'ADD_EMPLOYEE', 'เพิ่มพนักงาน');
    }

    echo json_encode(['status' => 'success']);
} catch (PDOException $e) {
    $userId = $_SESSION['id'] ?? null;
    if ($userId) {
        logActivity($conn, $userId, 'ADD_EMPLOYEE_FAILED', 'เพิ่มพนักงาน: ' . $e->getMessage(), null, 'ERROR');
    }

    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

