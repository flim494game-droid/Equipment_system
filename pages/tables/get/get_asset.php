<?php

require '../connectdatabase.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $sql = "SELECT assetID, assetNAME 
            FROM asset_register 
            WHERE is_active = 1 
            ORDER BY assetNAME ASC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $assets = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'data' => $assets
    ]);
} catch (PDOException $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode([
        'status' => 'error',
        'message' => 'เกิดข้อผิดพลาดในการดึงข้อมูล',
        'error_detail' => $e->getMessage() // 🛡️ ถ้าไม่ต้องการเปิดเผยให้ผู้ใช้ ก็เอาออก
    ]);
}
