<?php
header('Content-Type: application/json');
include '../connectdatabase.php';


$id = $_POST['id'] ?? null;

if (!$id) {
  echo json_encode(['status' => 'error', 'message' => 'ID ผู้ใช้ไม่ถูกต้อง']);
  exit;
}

try {
  // Soft delete: ปิดการใช้งานผู้ใช้
  $stmt = $conn->prepare("UPDATE usersanddepartment SET is_active = 0 WHERE id = :id");
  $stmt->execute([':id' => $id]);

  // บันทึก log
  $log = $conn->prepare("
    INSERT INTO user_log (action, target_user, ip_address, description)
    VALUES (:action, :target_user, :ip, :desc)
  ");
  $log->execute([
    ':action' => 'soft_delete',
    ':target_user' => $id,
    ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
    ':desc' => "ลบผู้ใช้ ID $id แบบ soft delete"
  ]);

  echo json_encode(['status' => 'success']);
} catch (PDOException $e) {
  echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
