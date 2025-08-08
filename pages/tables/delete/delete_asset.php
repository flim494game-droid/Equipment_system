<?php
include("../connectdatabase.php");

header('Content-Type: application/json');

// ฟังก์ชันบันทึกกิจกรรม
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
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
        $assetID = trim($_POST['id']);
        $userId = $_SESSION['id'] ?? null;

        if (!$userId) {
            echo json_encode(['status' => 'error', 'message' => 'Session หมดอายุหรือยังไม่เข้าสู่ระบบ']);
            exit;
        }

        // Soft delete
        $stmt = $conn->prepare("UPDATE asset_register SET is_active = 0 WHERE assetID = :id");
        $success = $stmt->execute([':id' => $assetID]);

        if ($success && $stmt->rowCount() > 0) {
            // บันทึก log
            logActivity($conn, $userId, 'SOFT_DELETE_ASSET', "Soft deleted asset with ID: $assetID", $assetID);

            echo json_encode(['status' => 'success']);
        } else {
            // บันทึก log กรณีไม่พบ asset หรือถูกลบไปแล้ว
            logActivity($conn, $userId, 'SOFT_DELETE_ASSET_FAILED', "Failed to soft delete asset with ID: $assetID - Not found or already deleted", $assetID, 'WARNING');

            echo json_encode(['status' => 'error', 'message' => 'ไม่พบหรือถูกลบไปแล้ว']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    }
} catch (PDOException $e) {
    // บันทึก log กรณีเกิดข้อผิดพลาด
    $userId = $_SESSION['id'] ?? null;
    logActivity($conn, $userId, 'SOFT_DELETE_ASSET_ERROR', "Error soft deleting asset: " . $e->getMessage(), $_POST['id'] ?? null, 'ERROR');

    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
