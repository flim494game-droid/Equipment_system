<?php
session_start();

$servername = "127.0.0.1";
$username = "root";
$password = "123456";
$port = "3307";

try {
    $pdo = new PDO("mysql:host=$servername;port=$port;dbname=computer_equipment;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // fallback หาก error ฐานข้อมูล
    header('Location: login.php');
    exit;
}

// ถ้ามี session ให้บันทึก log
if (isset($_SESSION['id'], $_SESSION['username'])) {
    $stmt = $pdo->prepare("INSERT INTO loginlogout_log (id, username, action, ip_address, user_agent)
                           VALUES (?, ?, 'logout', ?, ?)");
    $stmt->execute([
        $_SESSION['id'],
        $_SESSION['username'],
        $_SERVER['REMOTE_ADDR'],
        $_SERVER['HTTP_USER_AGENT']
    ]);
}

// เคลียร์ session และ redirect
session_unset();
session_destroy();

header('Location: ../../../pages/loginREGIS/real/login_F.php');
exit;
