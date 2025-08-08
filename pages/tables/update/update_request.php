<?php

include("../connectdatabase.php");
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'])) {
    $request_id = intval($_POST['request_id']);

    try {
        // อัปเดตสถานะเป็น Done
        $stmt = $conn->prepare("UPDATE request SET status = 'Done' WHERE request_id = :id");
        $stmt->bindParam(':id', $request_id, PDO::PARAM_INT);
        $stmt->execute();

        // ดึงข้อมูลคำร้อง (รวมถึง message_id)
        $stmt2 = $conn->prepare("
            SELECT r.type, r.location, r.problem, r.telegram_message_id, ud.username
            FROM request r
            JOIN usersanddepartment ud ON r.id = ud.id
            WHERE r.is_active = 1 AND r.request_id = :id
        ");
        $stmt2->execute([':id' => $request_id]);
        $row = $stmt2->fetch(PDO::FETCH_ASSOC);

        if ($row && $row['telegram_message_id']) {
            $message_id = $row['telegram_message_id'];
            $chat_id = "7834026352";
            $token = "7462801249:AAFWwW7LCjwxkIfVk__2ZHSxRRNtHBktY-A";

            // สร้างข้อความใหม่ (สถานะเสร็จแล้ว)
            $text = "✅ <b>คำร้องเสร็จสิ้นแล้ว</b>\n"
                  . "Request ID: $request_id\n"
                  . "ผู้แจ้ง: " . htmlspecialchars($row['username']) . "\n"
                  . "ประเภทครุภัณฑ์: " . htmlspecialchars($row['type']) . "\n"
                  . "ที่ตั้ง: " . htmlspecialchars($row['location']) . "\n"
                  . "ปัญหา: " . htmlspecialchars($row['problem']) . "\n"
                  . "<i>สถานะ: เสร็จสิ้นแล้ว</i>";

            // เรียก Telegram API เพื่อแก้ไขข้อความเดิม
            $editResponse = file_get_contents("https://api.telegram.org/bot$token/editMessageText?" . http_build_query([
                'chat_id' => $chat_id,
                'message_id' => $message_id,
                'text' => $text,
                'parse_mode' => 'HTML'
            ]));

            $editData = json_decode($editResponse, true);

            if (!$editData || !$editData['ok']) {
                echo json_encode(['success' => false, 'message' => 'อัปเดต Telegram ไม่สำเร็จ']);
                exit;
            }
        }

        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Missing request_id']);
}
