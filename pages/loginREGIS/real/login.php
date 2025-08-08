<?php
session_start();
$servername = "127.0.0.1";
$username = "root";
$password = "123456";
$port = "3307";

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;port=$port;dbname=computer_equipment;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'เชื่อมต่อฐานข้อมูลล้มเหลว: ' . $e->getMessage()]);
    exit;
}

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim($_POST['username'] ?? '');
    $passwordInput = trim($_POST['password'] ?? '');

    if (empty($usernameInput) || empty($passwordInput)) {
        $response['message'] = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
        echo json_encode($response);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM usersanddepartment WHERE username = ?");
    $stmt->execute([$usernameInput]);
    $user = $stmt->fetch();

    if ($user && password_verify($passwordInput, $user['password_hash'])) {
        session_regenerate_id(true); // ป้องกัน session fixation

        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id'];


        // ✅ บันทึก log การเข้าสู่ระบบ
        $logStmt = $pdo->prepare("INSERT INTO loginlogout_log (id, username, action, ip_address, user_agent)
                                VALUES (?, ?, 'login', ?, ?)");
        $logStmt->execute([
            $user['id'],
            $user['username'],
            $_SERVER['REMOTE_ADDR'],
            $_SERVER['HTTP_USER_AGENT']
        ]);

        // ✅ redirect แยกตาม role
        $redirect = ($user['role'] === 'admin') ? '../../../index.php' : '../../../user/index_user.php';

        echo json_encode([
            'success' => true,
            'message' => 'เข้าสู่ระบบสำเร็จ!',
            'redirect' => $redirect
        ]);
        exit;
    }

} else {
    $response['message'] = 'Method ไม่ถูกต้อง';
}

echo json_encode($response);
