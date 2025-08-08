<?php
$servername = "127.0.0.1";
$username = "root";
$password = "673190100";
$port = "3307";

try {
    $pdo = new PDO("mysql:host=$servername;port=$port;dbname=computer_equipment;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $e->getMessage()]);
    exit;
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

// บันทึกลงฐานข้อมูล
$stmt = $pdo->prepare("INSERT INTO contact_form (name, email, message) VALUES (?, ?, ?)");
$stmt->execute([$name, $email, $message]);

// ส่งแจ้งเตือน Telegram
$token = '7462801249:AAFWwW7LCjwxkIfVk__2ZHSxRRNtHBktY-A';
$chat_id = '7834026352';
$text = "📥 แบบฟอร์มใหม่:\nชื่อ: $name\nอีเมล: $email\nข้อความ: $message";

file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query([
    'chat_id' => $chat_id,
    'text' => $text
]));

echo "ส่งข้อมูลสำเร็จ!";
?>