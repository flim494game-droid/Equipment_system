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
    $employeeID = $_POST['id'];

    try {
        // ดึง    ก่อนลบ เพื่อบันทึก log
        $stmtSelect = $conn->prepare("SELECT departmentID FROM employee WHERE employeeID = :id");
        $stmtSelect->execute([':id' => $employeeID]);
        $row = $stmtSelect->fetch(PDO::FETCH_ASSOC);
        $departmentID = $row['departmentID'] ?? null;

        // Soft delete
        $stmt = $conn->prepare("UPDATE employee SET is_active = 0 WHERE employeeID = :id");
        $success = $stmt->execute([':id' => $employeeID]);

        if ($success) {
            // ✅ บันทึก log
            $userId = $_SESSION['id'] ?? null;
            if ($userId) {
                logActivity($conn, $userId, 'DELETE_EMPLOYEE', "ลบพนังงาน employeeID=$employeeID");
            }

            echo json_encode(['status' => 'success']);
        } else {
            throw new Exception('ไม่สามารถลบข้อมูลได้');
        }
    } catch (Exception $e) {
        // ✅ บันทึก log กรณี error
        $userId = $_SESSION['id'] ?? null;
        if ($userId) {
            logActivity($conn, $userId, 'DELETE_EMPLOYEE_FAILED', 'ลบพนังงานล้มเหลว: ' . $e->getMessage(), null,'ERROR');
        }

        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
