<?php
session_start();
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


// รับค่าจาก POST
$username = $_POST['username'];
$password = $_POST['password'];

// ดึงข้อมูลผู้ใช้
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['user_password'])) {
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_roles'] = $user['user_roles'];

    // สร้าง redirect
    switch ($user['user_roles']) {
        case 'admin':
            $redirect = 'admin.php';
            break;
        case 'officer':
            $redirect = 'officer.php';
            break;
        case 'user':
            $redirect = 'user.php';
            break;
        default:
            $redirect = 'login.html';
    }

    echo json_encode(['status' => 'success', 'redirect' => $redirect]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid username or password']);
}
?>
