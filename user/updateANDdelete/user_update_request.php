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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = $_SESSION['id'] ?? null;
    if (!$userId) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณาล็อกอินก่อน']);
        exit;
    }

    $id = $_POST['request_id'] ?? null;
    $type = $_POST['type'] ?? null;
    $location = $_POST['location'] ?? null;
    $problem = $_POST['problem'] ?? null;

    if (!$id || !$type || !$location || !$problem) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
        exit;
    }

    // อัปเดตข้อมูล request ในฐานข้อมูล
    $stmt = $conn->prepare("UPDATE request SET 
        type = :type,
        location = :location,
        problem = :problem
        WHERE request_id = :id
    ");

    $success = $stmt->execute([
        ':type' => $type,
        ':location' => $location,
        ':problem' => $problem,
        ':id' => $id
    ]);

    if (!$success) {
        $logMessage = "อัปเดตคำร้องล้มเหลว Request ID: $id";
        logActivity($conn, $userId, 'UPDATE_REQUEST_FAILED', $logMessage, null, 'ERROR');
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถอัปเดตข้อมูลได้']);
        exit;
    }

    // ดึงชื่อผู้ใช้
    $stmtUser = $conn->prepare("SELECT username FROM usersanddepartment WHERE id = :id");
    $stmtUser->execute([':id' => $userId]);
    $userRow = $stmtUser->fetch(PDO::FETCH_ASSOC);
    $username = $userRow ? $userRow['username'] : 'ไม่พบชื่อผู้ใช้';

    // เตรียมข้อความ Telegram
    $text = "✏️ <b>มีการแก้ไขคำร้อง</b>\n"
          . "Request ID: $id\n"
          . "ผู้แจ้ง: " . htmlspecialchars($username) . "\n"
          . "ประเภทครุภัณฑ์: " . htmlspecialchars($type) . "\n"
          . "ที่ตั้ง: " . htmlspecialchars($location) . "\n"
          . "ปัญหา: " . htmlspecialchars($problem);

    // ค่า token และ chat_id
    $token = "7462801249:AAFWwW7LCjwxkIfVk__2ZHSxRRNtHBktY-A";
    $chat_id = "7834026352";

    // ดึง message_id ที่เคยส่งไว้
    $stmtMsg = $conn->prepare("SELECT telegram_message_id FROM request WHERE request_id = :id");
    $stmtMsg->execute([':id' => $id]);
    $rowMsg = $stmtMsg->fetch(PDO::FETCH_ASSOC);
    $message_id = $rowMsg ? $rowMsg['telegram_message_id'] : null;

    if ($message_id) {
        // แก้ไขข้อความ Telegram แทนส่งใหม่
        $editResponse = file_get_contents("https://api.telegram.org/bot$token/editMessageText?" . http_build_query([
            'chat_id' => $chat_id,
            'message_id' => $message_id,
            'text' => $text,
            'parse_mode' => 'HTML'
        ]));

        $editData = json_decode($editResponse, true);

        if (!$editData || !$editData['ok']) {
            // แก้ไขข้อความล้มเหลว ให้ส่งข้อความใหม่แทน
            $sendResponse = file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query([
                'chat_id' => $chat_id,
                'text' => $text,
                'parse_mode' => 'HTML'
            ]));

            $sendData = json_decode($sendResponse, true);

            if ($sendData && isset($sendData['result']['message_id'])) {
                $new_message_id = $sendData['result']['message_id'];

                // อัปเดต message_id ในฐานข้อมูล
                $updateStmt = $conn->prepare("UPDATE request SET telegram_message_id = :message_id WHERE request_id = :id");
                $updateStmt->execute([
                    ':message_id' => $new_message_id,
                    ':id' => $id
                ]);
            } else {
                logActivity($conn, $userId, 'TELEGRAM_SEND_FAILED', "ส่งข้อความ Telegram ใหม่ล้มเหลวสำหรับ Request ID: $id", null, 'ERROR');
            }
        }
    } else {
        // กรณีไม่มี message_id ส่งข้อความใหม่และเก็บ message_id
        $sendResponse = file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query([
            'chat_id' => $chat_id,
            'text' => $text,
            'parse_mode' => 'HTML'
        ]));

        $sendData = json_decode($sendResponse, true);

        if ($sendData && isset($sendData['result']['message_id'])) {
            $new_message_id = $sendData['result']['message_id'];

            // อัปเดต message_id ในฐานข้อมูล
            $updateStmt = $conn->prepare("UPDATE request SET telegram_message_id = :message_id WHERE request_id = :id");
            $updateStmt->execute([
                ':message_id' => $new_message_id,
                ':id' => $id
            ]);
        } else {
            logActivity($conn, $userId, 'TELEGRAM_SEND_FAILED', "ส่งข้อความ Telegram ใหม่ล้มเหลวสำหรับ Request ID: $id", null, 'ERROR');
        }
    }

    // บันทึก log กิจกรรม
    $logMessage = "แก้ไขคำร้อง Request ID: $id, ประเภท: $type, ที่ตั้ง: $location, ปัญหา: $problem";
    logActivity($conn, $userId, 'UPDATE_REQUEST', $logMessage);

    echo json_encode(['status' => 'success']);
}
