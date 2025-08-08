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

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    $maintenanceID = $_POST['id'];

    try {
        // ดึง    ก่อนลบ เพื่อบันทึก log
        $stmtSelect = $conn->prepare("SELECT assetID FROM maintenance WHERE maintenanceID = :id");
        $stmtSelect->execute([':id' => $maintenanceID]);
        $row = $stmtSelect->fetch(PDO::FETCH_ASSOC);
        $assetID = $row['assetID'] ?? null;

        // Soft delete
        $stmt = $conn->prepare("UPDATE maintenance SET is_active = 0 WHERE maintenanceID = :id");
        $success = $stmt->execute([':id' => $maintenanceID]);

        if ($success) {
            // ✅ บันทึก log
            $userId = $_SESSION['id'] ?? null;
            if ($userId) {
                logActivity($conn, $userId, 'DELETE_MAINTENANCE', "ลบข้อมูลบำรุงรักษา maintenanceID=$maintenanceID", $assetID);
            }

            echo json_encode(['status' => 'success']);
        } else {
            throw new Exception('ไม่สามารถลบข้อมูลได้');
        }
    } catch (Exception $e) {
        // ✅ บันทึก log กรณี error
        $userId = $_SESSION['id'] ?? null;
        if ($userId) {
            logActivity($conn, $userId, 'DELETE_MAINTENANCE_FAILED', 'ลบข้อมูลบำรุงรักษาล้มเหลว: ' . $e->getMessage(), $assetID ?? null, 'ERROR');
        }

        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
