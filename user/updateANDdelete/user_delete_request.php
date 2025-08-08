<?php
include("../databaseconnect.php");
header('Content-Type: application/json');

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

// รับค่า request ID จาก POST
$id = isset($_POST['id']) ? $_POST['id'] : null;

if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'Missing request ID']);
    exit;
}

// ดึง message_id จาก request_id
$stmt = $conn->prepare("SELECT telegram_message_id FROM request WHERE request_id = :id");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row && !empty($row['telegram_message_id'])) {
    $message_id = $row['telegram_message_id'];
    $chat_id = "7834026352";
    $token = "7462801249:AAFWwW7LCjwxkIfVk__2ZHSxRRNtHBktY-A";
    $deleteUrl = "https://api.telegram.org/bot$token/deleteMessage?" . http_build_query([
        'chat_id' => $chat_id,
        'message_id' => $message_id
    ]);

    $response = file_get_contents($deleteUrl);
    $responseData = json_decode($response, true);

    if (!$responseData['ok']) {
        logActivity($conn, $_SESSION['user_id'], 'DELETE_REQUEST', 'Failed to delete Telegram message', $id, 'WARNING');
    }
}

// ลบข้อมูลจาก DB
$stmt = $conn->prepare("DELETE FROM request WHERE request_id = :id");
$success = $stmt->execute([':id' => $id]);

if ($success) {
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    $logMessage = "ลบคำร้องสำเร็จ Request ID: $id";
    logActivity($conn, $userId, 'DELETE_REQUEST', $logMessage, null);
    echo json_encode(['status' => 'success']);
} else {
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    $logMessage = "อัปเดตคำร้องล้มเหลว Request ID: $id";
    logActivity($conn, $userId, 'DELETE_REQUEST_FAILED', $logMessage, null, 'ERROR');
    echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถอัปเดตข้อมูลได้']);
}
?>
