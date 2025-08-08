<?php
include("connectdatabase.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_POST['id'] ?? null;
    $newPassword = $_POST['new_password'] ?? '';

    if ($userId && $newPassword) {
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE usersanddepartment SET password_hash = :password_hash WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':password_hash' => $passwordHash,
            ':id' => $userId
        ]);

        echo json_encode(['status' => 'success', 'message' => 'รีเซ็ตรหัสผ่านเรียบร้อยแล้ว']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'ข้อมูลไม่ครบ']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Method ไม่ถูกต้อง']);
}
