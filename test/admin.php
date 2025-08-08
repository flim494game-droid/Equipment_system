<?php
session_start();
header('Content-Type: text/html; charset=utf-8');

// ตรวจสอบว่า login หรือยัง
if (!isset($_SESSION['username']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.html");
    exit;
}

// เชื่อมต่อฐานข้อมูล
$servername = "127.0.0.1";
$username = "root";
$password = "673190100";
$port = "3307";

try {
    $conn = new PDO("mysql:host=$servername;port=$port;dbname=computer_equipment;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}

// ถ้า login เป็น admin แล้ว
echo "<h2>Welcome Admin: " . htmlspecialchars($_SESSION['username']) . "</h2>";
?>
<a href="logout.php">Logout</a>
