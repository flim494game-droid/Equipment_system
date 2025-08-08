<?php
header('Content-Type: application/json');
include '../connectdatabase.php';

$data = $_POST;

// ตรวจสอบข้อมูลที่จำเป็น
$requiredFields = ['username', 'password', 'role'];
foreach ($requiredFields as $field) {
    if (empty($data[$field])) {
        echo json_encode(['status' => 'error', 'message' => "กรุณากรอกข้อมูล: $field"]);
        exit;
    }
}

// ตรวจสอบว่ามี username ซ้ำหรือไม่
$checkStmt = $conn->prepare("SELECT COUNT(*) FROM usersanddepartment WHERE username = :username");
$checkStmt->bindParam(':username', $data['username']);
$checkStmt->execute();
$existingUserCount = $checkStmt->fetchColumn();

if ($existingUserCount > 0) {
    echo json_encode(['status' => 'duplicate', 'message' => 'ชื่อผู้ใช้นี้มีอยู่ในระบบแล้ว']);
    exit;
}

// ฟังก์ชันบันทึก log
function logUserAction($conn, $action, $target_user_id, $description = null) {
    $stmt = $conn->prepare("
        INSERT INTO user_log (action, target_user, ip_address, description)
        VALUES (:action, :target_user, :ip_address, :description)
    ");
    $stmt->execute([
        ':action'       => $action,
        ':target_user'  => $target_user_id,
        ':ip_address'   => $_SERVER['REMOTE_ADDR'] ?? null,
        ':description'  => $description
    ]);
}

try {
    // Hash รหัสผ่าน
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

    // เพิ่ม user
    $stmt = $conn->prepare("
        INSERT INTO usersanddepartment (username, password_hash, role)
        VALUES (:username, :password_hash, :role)
    ");
    $stmt->bindParam(':username', $data['username']);
    $stmt->bindParam(':password_hash', $hashedPassword);
    $stmt->bindParam(':role', $data['role']);
    $stmt->execute();

    $newUserId = $conn->lastInsertId();
    $adminId = $_SESSION['id'] ?? 'ไม่ทราบ';

    $desc = "ผู้ดูแล ID: {$adminId} ได้เพิ่มผู้ใช้ใหม่: {$data['username']} (ID: {$newUserId})";
    logUserAction($conn, 'create', $newUserId, $desc);

    echo json_encode(['status' => 'success', 'message' => 'เพิ่มผู้ใช้สำเร็จ']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
