<?php
header('Content-Type: application/json');

$servername = "127.0.0.1";
$username = "root";
$password = "673190100";
$port = "3307";

try {
    $conn = new PDO("mysql:host=$servername;port=$port;dbname=computer_equipment;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $e->getMessage()]);
    exit;
}

session_start();
session_unset(); // เคลียร์ตัวแปรใน session
session_destroy(); // ทำลาย session
header("Location: login.html"); // กลับไปหน้า Login
exit();
?>
