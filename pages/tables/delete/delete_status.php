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
    $statusID = $_POST['id'];
    $userId = $_SESSION['id'] ?? null;

    try {
        // ดึง assetID เพื่อนำไปเก็บใน log
        $stmtGet = $conn->prepare("SELECT assetID FROM status WHERE statusID = :id");
        $stmtGet->execute([':id' => $statusID]);
        $row = $stmtGet->fetch(PDO::FETCH_ASSOC);
        $assetID = $row['assetID'] ?? null;

        // Soft delete: เปลี่ยน is_active = 0
        $stmt = $conn->prepare("UPDATE status SET is_active = 0 WHERE statusID = :id");
        $success = $stmt->execute([':id' => $statusID]);

        if ($success) {
            // ✅ log กรณีลบสำเร็จ
            if ($userId) {
                $msg = "ลบข้อมูลสถานะของ assetID={$assetID} (statusID={$statusID})";
                logActivity($conn, $userId, 'DELETE_STATUS', $msg, $assetID);
            }

            echo json_encode(['status' => 'success']);
        } else {
            throw new Exception('ไม่สามารถลบข้อมูลได้');
        }
    } catch (Exception $e) {
        // ✅ log กรณีเกิดข้อผิดพลาด
        if ($userId) {
            logActivity($conn, $userId, 'DELETE_STATUS_FAILED', $e->getMessage(), $assetID ?? null, 'ERROR');
        }

        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
?>

