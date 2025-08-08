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

    $id = $_POST['maintenanceID'];
    $assetID = $_POST['assetID'];
    $mainDATE = $_POST['mainDATE'];
    $checklist = $_POST['checklist'];
    $situation = $_POST['situation'];
    $maintenanceLIST = $_POST['maintenanceLIST'];
    $result = $_POST['result'];

    $stmt = $conn->prepare("UPDATE maintenance SET 
        assetID = :assetID,
        mainDATE = :mainDATE,
        checklist = :checklist,
        situation = :situation,
        maintenanceLIST = :maintenanceLIST,
        result = :result
        WHERE maintenanceID = :id
    ");

    $success = $stmt->execute([
        ':assetID' => $assetID,
        ':mainDATE' => $mainDATE,
        ':checklist' => $checklist,
        ':situation' => $situation,
        ':maintenanceLIST' => $maintenanceLIST,
        ':result' => $result,
        ':id' => $id
    ]);

    if ($success) {
        // ✅ บันทึก log หลังอัปเดตสำเร็จ
        logActivity($conn, $userId, 'UPDATE_MAINTENANCE', 'แก้ไขข้อมูลการบำรุงรักษา', $assetID);
        echo json_encode(['status' => 'success']);
    } else {
        logActivity($conn, $userId, 'UPDATE_MAINTENANCE_FAILED', 'อัปเดตข้อมูลการบำรุงรักษาไม่สำเร็จ', $assetID, 'ERROR');
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถอัปเดตข้อมูลได้']);
    }
}
