<?php

include '../connectdatabase.php';

header('Content-Type: application/json');

$data = $_POST;
$userId = $_SESSION['id'] ?? null;

// เช็ค session ว่ายังล็อกอินอยู่ไหม
if (!$userId) {
    echo json_encode(['status' => 'error', 'message' => 'Session หมดอายุหรือยังไม่เข้าสู่ระบบ']);
    exit;
}

// ฟังก์ชันบันทึกกิจกรรม (log)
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

try {
    // --- 1. แปลงไฟล์ contract เป็น base64 ---
    $contractBase64 = null;
    if (!empty($_FILES['contractFile']['name']) && $_FILES['contractFile']['error'] === UPLOAD_ERR_OK) {
        // อ่านข้อมูลไฟล์
        $fileData = file_get_contents($_FILES['contractFile']['tmp_name']);
        // แปลงเป็น base64
        $contractBase64 = base64_encode($fileData);
    }


    // --- 3. เตรียมคำสั่ง INSERT ---
    $stmt = $conn->prepare("
        INSERT INTO asset_register (
            assetNUM, assetTYPE, assetNAME, brand, model, Serial_No, date,
            source, price, year, contract, is_active
        ) VALUES (
            :assetNUM, :assetTYPE, :assetNAME, :brand, :model, :Serial_No, :date,
            :source, :price, :year, :contract, 1
        )
    ");

    // --- 4. ผูกพารามิเตอร์ ---
    $stmt->bindParam(':assetNUM', $data['assetNUM']);
    $stmt->bindParam(':assetTYPE', $data['assetTYPE']);
    $stmt->bindParam(':assetNAME', $data['assetNAME']);
    $stmt->bindParam(':brand', $data['brand']);
    $stmt->bindParam(':model', $data['model']);
    $stmt->bindParam(':Serial_No', $data['Serial_No']);
    $stmt->bindParam(':date', $data['date']);
    $stmt->bindParam(':source', $data['source']);
    $stmt->bindParam(':price', $data['price']);
    $stmt->bindParam(':year', $data['year']);
    $stmt->bindParam(':contract', $contractBase64);     // base64 contract

    // --- 5. รันคำสั่ง INSERT ---
    $stmt->execute();

    // --- 6. ดึง assetID ที่เพิ่มล่าสุด ---
    $lastAssetId = $conn->lastInsertId();

    // --- 7. บันทึก log กิจกรรม ---
    logActivity($conn, $userId, 'CREATE_ASSET', 'เพิ่มครุภัณฑ์ใหม่เรียบร้อย', $lastAssetId);

    // --- 8. ส่งผลลัพธ์กลับ ---
    echo json_encode(['status' => 'success']);

} catch (Exception $e) {
    // ถ้าเกิดข้อผิดพลาด ให้บันทึก log และส่ง error กลับ
    logActivity($conn, $userId, 'CREATE_ASSET_FAILED', 'เกิดข้อผิดพลาดในการเพิ่มครุภัณฑ์: ' . $e->getMessage(), null, 'ERROR');
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
