<?php
session_start();

// ✅ ป้องกันผู้ที่ยังไม่ได้ login หรือไม่ใช่ admin
// if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
//     header("Location: login.html");
//     exit;
// }

$servername = "127.0.0.1";
$username = "root";
$password = "123456";
$port = "3307";

try {
    $pdo = new PDO("mysql:host=$servername;port=$port;dbname=computer_equipment;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Connection failed: ' . $e->getMessage()]);
    exit;
}

header('Content-Type: application/json');

$data = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = $_POST['role'] ?? 'user';

    if (strlen($username) < 1 || strlen($password) < 6) {
        $data['message'] = "Username ต้องมีอย่างน้อย 3 ตัว และ Password อย่างน้อย 6 ตัว";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $data['message'] = "Username นี้มีคนใช้งานแล้ว";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");

            if ($stmt->execute([$username, $passwordHash, $role])) {
                $data['success'] = true;
                $data['message'] = "เพิ่มผู้ใช้สำเร็จ";
            } else {
                $data['message'] = "เกิดข้อผิดพลาดในการเพิ่มผู้ใช้";
            }
        }
    }
} else {
    $data['message'] = "Method ไม่ถูกต้อง";
}

echo json_encode($data);
