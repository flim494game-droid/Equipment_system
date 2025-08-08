<?php
header('Content-Type: application/json');
include '../connectdatabase.php';


// ✅ ฟังก์ชันบันทึก log กิจกรรม
function logActivity($conn, $userId, $action, $message, $assetId = null, $level = 'INFO') {
    $stmt = $conn->prepare("
        INSERT INTO activity_logs (user_id, action, asset_id, message, log_level)
        VALUES (:user_id, :action, :asset_id, :message, :log_level)
    ");
    $stmt->execute([
        ':user_id' => $userId,
        ':action' => $action,
        ':asset_id' => $assetId,
        ':message' => $message,
        ':log_level' => $level
    ]);
}

// ✅ ฟังก์ชันดึงชื่อจาก ID โดยกำหนดคอลัมน์ตามตาราง
function getNameById($conn, $table, $id) {
    if (!$id) return null;

    // ระบุชื่อคอลัมน์ที่ต้องการ SELECT ตามตาราง
    $field = match ($table) {
        'employee' => 'employeename',                   
        'usersanddepartment' => 'username',  
        default => 'name'   
    };

   $keyColumn = match ($table) {
        'employee' => 'employeeID',
        'usersanddepartment' => 'id',  // เปลี่ยนตรงนี้ตามโครงสร้างจริง
        default => 'id'
    };

    $stmt = $conn->prepare("SELECT $field FROM $table WHERE $keyColumn = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result[$field] ?? null;
}

$data = $_POST;
$userId = $_SESSION['id'] ?? null;

if (empty($data['statusID'])) {
    echo json_encode(['status' => 'error', 'message' => 'ไม่พบ statusID']);
    exit;
}

// 🔍 ดึงข้อมูลเดิมจากฐานข้อมูล
$stmt = $conn->prepare("SELECT assetID, employeeID, id FROM status WHERE statusID = :statusID");
$stmt->execute([':statusID' => $data['statusID']]);
$oldData = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$oldData) {
    echo json_encode(['status' => 'error', 'message' => 'ไม่พบข้อมูลเดิม']);
    exit;
}

try {
    // 🔄 ตรวจสอบการเปลี่ยนแปลง
    $employeeChanged = $oldData['employeeID'] != $data['employeeID'];
    $positionChanged = $oldData['id'] != $data['id'];

    // ✏️ อัปเดตตาราง status
    $updateStmt = $conn->prepare("
        UPDATE status SET
            assetID = :assetID,
            employeeID = :employeeID,
            id = :id,
            status = :status
        WHERE statusID = :statusID
    ");
    $updateStmt->execute([
        ':assetID' => $data['assetID'],
        ':employeeID' => $data['employeeID'],
        ':id' => $data['id'],
        ':status' => $data['status'],
        ':statusID' => $data['statusID']
    ]);

    // ✅ ถ้ามีการเปลี่ยนแปลงใด ๆ → บันทึกลง responsible_changes
    if ($employeeChanged || $positionChanged) {
        // ดึงชื่อพนักงานและตำแหน่ง
        $oldEmpName = getNameById($conn, 'employee', $oldData['employeeID']);
        $newEmpName = getNameById($conn, 'employee', $data['employeeID']);
        $oldPosName = getNameById($conn, 'usersanddepartment', $oldData['id']);
        $newPosName = getNameById($conn, 'usersanddepartment', $data['id']);
         if (!$employeeChanged) {
        $newEmpName = "ไม่มีการเปลี่ยนแปลง";
        }
        if (!$positionChanged) {
        $newPosName = "ไม่มีการเปลี่ยนแปลง";
        }
        $insertChange = $conn->prepare("
            INSERT INTO responsible_changes (
                statusID, assetID,
                old_employee_name, new_employee_name,
                old_position_name, new_position_name
            ) VALUES (
                :statusID, :assetID,
                :oldEmpName, :newEmpName,
                :oldPosName, :newPosName
            )
        ");
        $insertChange->execute([
            ':statusID' => $data['statusID'],
            ':assetID' => $data['assetID'],
            ':oldEmpName' => $oldEmpName,
            ':newEmpName' => $newEmpName,
            ':oldPosName' => $oldPosName,
            ':newPosName' => $newPosName
        ]);
    }

    // ✅ Log ปกติ
    logActivity($conn, $userId, 'UPDATE_STATUS', 'อัปเดตสถานะเรียบร้อย', $data['assetID']);
    echo json_encode(['status' => 'success']);
} catch (PDOException $e) {
    logActivity($conn, $userId, 'UPDATE_STATUS_FAILED', 'อัปเดตสถานะไม่สำเร็จ: ' . $e->getMessage(), $data['assetID'], 'ERROR');
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
