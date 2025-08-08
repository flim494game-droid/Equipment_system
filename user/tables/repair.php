<?php
include("../databaseconnect.php");
header('Content-Type: application/json; charset=utf-8');

// เชื่อมต่อฐานข้อมูล

// รับค่าจากฟอร์ม
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';           // รหัสครุภัณฑ์
    $location = $_POST['location'] ?? ''; // รหัสแผนก
    $problem = $_POST['problem'] ?? ''; // ปัญหา
    $userid = $_SESSION['id'] ?? ''; // แผนก

    if (empty($type) || empty($location) || empty($problem)) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
        exit;
    }

    try {
        // ดึงชื่อแผนก
        $stmt = $conn->prepare("SELECT username FROM usersanddepartment WHERE id = :id");
        $stmt->execute([':id' => $userid]);
        $deptRow = $stmt->fetch(PDO::FETCH_ASSOC);
        $username = $deptRow ? $deptRow['username'] : 'ไม่พบชื่อแผนก';

        $stmt = $conn->prepare("INSERT INTO request (type, location, problem, id) VALUES (:type, :location, :problem, :id)");
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':location', $location);
        $stmt->bindParam(':problem', $problem);
        $stmt->bindParam(':id', $userid);
        $stmt->execute();

        $request_id = $conn->lastInsertId();

        $token = "7462801249:AAFWwW7LCjwxkIfVk__2ZHSxRRNtHBktY-A";
        $chat_id = "7834026352";
        $text = "📢 แจ้งปัญหาใหม่\n"
            . "Request ID: $request_id\n"
            . "ประเภทครุภัณฑ์: $type\n"
            . "แผนก: $username\n"
            . "ที่ตั้ง: $location\n"
            . "ปัญหา: $problem";

        // ... โค้ดอื่น ๆ

        // ส่งข้อความไป Telegram แล้วเก็บ response
        $response = file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query([
            'chat_id' => $chat_id,
            'text' => $text,
            'parse_mode' => 'HTML'
        ]));

        // แปลง JSON response เพื่อดึง message_id
        $responseData = json_decode($response, true);
        if ($responseData && isset($responseData['result']['message_id'])) {
            $message_id = $responseData['result']['message_id'];

            // บันทึก message_id ลงฐานข้อมูล (สมมติว่ามี column ชื่อ telegram_message_id ในตาราง request)
            $updateStmt = $conn->prepare("UPDATE request SET telegram_message_id = :message_id WHERE request_id = :request_id");
            $updateStmt->execute([
                ':message_id' => $message_id,
                ':request_id' => $request_id
            ]);
        }

        echo json_encode(['status' => 'success', 'message' => 'บันทึกข้อมูลและแจ้งเตือนเรียบร้อยแล้ว']);
    } catch(PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถบันทึกได้ ']);
    }
}