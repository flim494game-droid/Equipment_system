<?php
include '../connectdatabase.php';

header('Content-Type: application/json');

$data = $_POST;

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

try {
    $stmt = $conn->prepare("
        INSERT INTO maintenance (mainDATE, checklist, situation, maintenanceLIST, result, assetID)
        VALUES (:mainDATE, :checklist, :situation, :maintenanceLIST, :result, :assetID)
    ");

    $stmt->bindParam(':mainDATE', $data['mainDATE']);
    $stmt->bindParam(':checklist', $data['checklist']);
    $stmt->bindParam(':situation', $data['situation']);
    $stmt->bindParam(':maintenanceLIST', $data['maintenanceLIST']);
    $stmt->bindParam(':result', $data['result']);
    $stmt->bindParam(':assetID', $data['assetID'], PDO::PARAM_INT);

    $stmt->execute();

    // ✅ บันทึก log หลังจาก insert สำเร็จ
    $userId = $_SESSION['id'] ?? null;
    if ($userId) {
        logActivity($conn, $userId, 'ADD_MAINTENANCE', 'เพิ่มข้อมูลการบำรุงรักษา', $data['assetID']);
    }

    echo json_encode(['status' => 'success']);
} catch (PDOException $e) {
    // ✅ บันทึก log เมื่อเกิดข้อผิดพลาด
    $userId = $_SESSION['id'] ?? null;
    if ($userId) {
        logActivity($conn, $userId, 'ADD_MAINTENANCE_FAILED', 'เพิ่มข้อมูลบำรุงรักษาล้มเหลว: ' . $e->getMessage(), $data['assetID'], 'ERROR');
    }

    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
