<?php
date_default_timezone_set('Asia/Bangkok');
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

define('BOT_TOKEN', '7462801249:AAFWwW7LCjwxkIfVk__2ZHSxRRNtHBktY-A');
define('CHAT_ID', '7834026352'); // อาจใช้จาก user ที่ subscribe ก็ได้
?>