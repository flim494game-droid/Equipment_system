<?php

include("../connectdatabase.php");

header('Content-Type: application/json');

// ตรวจสอบ session
$userId = $_SESSION['id'] ?? null;
if (!$userId) {
    echo json_encode(['status' => 'error', 'message' => 'ยังไม่เข้าสู่ระบบ']);
    exit;
}

// ฟังก์ชัน log activity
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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // ดึงข้อมูล POST
    $assetID = $_POST['assetID'] ?? null;
    if (!$assetID) {
        echo json_encode(['status' => 'error', 'message' => 'ไม่พบ assetID']);
        exit;
    }

    // โฟลเดอร์เก็บไฟล์
    $uploadDir = '../uploads/contracts/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $contractBase64 = null;

    // ตรวจสอบว่าอัปโหลดไฟล์ใหม่หรือไม่
    if (isset($_FILES['contractFile']) && $_FILES['contractFile']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['contractFile']['tmp_name'];
        $fileData = file_get_contents($fileTmp);
        $contractBase64 = base64_encode($fileData);

        logActivity($conn, $userId, 'UPLOAD_CONTRACT', "Uploaded contract as base64 string.", $assetID);
    } elseif (!empty($_POST['oldContractBase64'])) {
        $contractBase64 = $_POST['oldContractBase64'];
    }

    // เตรียม field และ parameter สำหรับ SQL
    $updateFields = [
        'assetNUM = :assetNUM',
        'assetTYPE = :assetTYPE',
        'assetNAME = :assetNAME',
        'brand = :brand',
        'model = :model',
        'Serial_No = :Serial_No',
        'date = :date',
        'source = :source',
        'price = :price',
        'year = :year'
    ];

    $params = [
        ':assetNUM' => $_POST['assetNUM'],
        ':assetTYPE' => $_POST['assetTYPE'],
        ':assetNAME' => $_POST['assetNAME'],
        ':brand' => $_POST['brand'],
        ':model' => $_POST['model'],
        ':Serial_No' => $_POST['Serial_No'],
        ':date' => $_POST['date'] ?: null,
        ':source' => $_POST['source'],
        ':price' => $_POST['price'] !== '' ? $_POST['price'] : null,
        ':year' => $_POST['year'],
        ':assetID' => $assetID
    ];

    // ถ้ามีไฟล์แนบใหม่หรือ base64 เดิม ให้เพิ่มเข้า SQL
    if (!is_null($contractBase64)) {
        $updateFields[] = 'contract = :contract';
        $params[':contract'] = $contractBase64;
    }

    // สร้าง SQL update ตาม field ที่มี
    $sql = "UPDATE asset_register SET " . implode(", ", $updateFields) . " WHERE assetID = :assetID";
    $stmt = $conn->prepare($sql);
    $success = $stmt->execute($params);

    if ($success) {
        logActivity($conn, $userId, 'UPDATE_ASSET', 'Updated asset data successfully.', $assetID);
        echo json_encode(['status' => 'success']);
    } else {
        $errorInfo = $stmt->errorInfo();
        logActivity($conn, $userId, 'UPDATE_ASSET_FAILED', 'Failed to update asset: ' . $errorInfo[2], $assetID, 'ERROR');
        echo json_encode(['status' => 'error', 'message' => 'อัปเดตข้อมูลไม่สำเร็จ']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
}
