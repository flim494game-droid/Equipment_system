<?php

include("../connectdatabase.php");
header('Content-Type: application/json');

// ✅ ฟังก์ชันบันทึก log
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

// ✅ เริ่มอัปเดตข้อมูล
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = $_SESSION['id'] ?? null;  // ดึง user ID จาก session

    $id = $_POST['employeeID'];
    $employeeNUM = $_POST['employeeNUM'];
    $employeename = $_POST['employeename'];
    $departmentID = $_POST['departmentID'];

    $stmt = $conn->prepare("UPDATE employee SET 
        employeeNUM = :employeeNUM,
        employeename = :employeename,
        departmentID = :departmentID
        WHERE employeeID = :id
    ");

    $success = $stmt->execute([
        ':employeeNUM' => $employeeNUM,
        ':employeename' => $employeename,
        ':departmentID' => $departmentID,
        ':id' => $id
    ]);

    if ($success) {
        // ✅ บันทึก log หลังอัปเดตสำเร็จ
        logActivity($conn, $userId, 'UPDATE_EMPLOYEE', 'แก้ไขพนักงาน', null);
        echo json_encode(['status' => 'success']);
    } else {
        logActivity($conn, $userId, 'UPDATE_EMPLOYEE_FAILED', 'อัปเดตพนักงานไม่สำเร็จ', null, 'ERROR');
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถอัปเดตข้อมูลได้']);
    }
}
