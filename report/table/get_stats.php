<?php
require_once 'connectdatabase.php';

$response = [
    "total" => 0,
    "pending" => 0,
    "done" => 0,
    "departments" => [],
    "monthly" => []
];

try {
    // จำนวนคำร้องทั้งหมด
    $stmt = $conn->query("SELECT COUNT(*) as count FROM requests");
    $response['total'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // จำนวนคำร้องที่รอการซ่อม
    $stmt = $conn->query("SELECT COUNT(*) as count FROM requests WHERE status = 'pending'");
    $response['pending'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // จำนวนคำร้องที่ซ่อมเสร็จแล้ว
    $stmt = $conn->query("SELECT COUNT(*) as count FROM requests WHERE status = 'done'");
    $response['done'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // คำร้องแยกตามแผนก
    $stmt = $conn->query("SELECT department as name, COUNT(*) as count FROM requests GROUP BY department");
    $response['departments'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // คำร้องรายเดือน
    $stmt = $conn->query("
        SELECT DATE_FORMAT(request_date, '%Y-%m') AS month, COUNT(*) as count 
        FROM requests 
        GROUP BY month 
        ORDER BY month
    ");
    $response['monthly'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($response, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
