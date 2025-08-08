<?php
header('Content-Type: application/json');
include '../connectdatabase.php';


$data = $_POST;

// ตรวจสอบข้อมูลที่จำเป็นจากโมเดลฟอร์ม
$requiredFields = ['assetID', 'employeeID', 'id', 'status'];
foreach ($requiredFields as $field) {
    if (empty($data[$field])) {
        echo json_encode(['status' => 'error', 'message' => "กรุณากรอกข้อมูล: $field"]);
        exit;
    }
}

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
    $stmt = $conn->prepare("
        INSERT INTO status (assetID, employeeID, id, status)
        VALUES (:assetID, :employeeID, :id, :status)
    ");

    $stmt->bindParam(':assetID', $data['assetID']);
    $stmt->bindParam(':employeeID', $data['employeeID']); // <- ใช้ชื่อใหม่จากฟอร์ม
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':status', $data['status']);

    $stmt->execute();

    $userId = $_SESSION['id'] ?? null;
    if ($userId) {
        $msg = "เพิ่มสถานะการใช้งานครุภัณฑ์ assetID={$data['assetID']} | ผู้รับผิดชอบ: {$data['employeeID']} | แผนกที่ตั้ง: {$data['id']} | สถานะ: {$data['status']}";
        logActivity($conn, $userId, 'INSERT_STATUS', $msg, $data['assetID']);
    }

    echo json_encode(['status' => 'success']);
} catch (PDOException $e) {
    $userId = $_SESSION['id'] ?? null;
    if ($userId) {
        logActivity($conn, $userId, 'INSERT_STATUS_FAILED', 'เกิดข้อผิดพลาด: ' . $e->getMessage(), $data['assetID'] ?? null, 'ERROR');
    }

    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
