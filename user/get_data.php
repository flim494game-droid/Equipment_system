<?php
include("databaseconnect.php");
header('Content-Type: application/json; charset=utf-8');

// ตรวจสอบว่าผู้ใช้ล็อกอินหรือยัง
if (!isset($_SESSION['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'ไม่ได้ล็อกอิน']);
    exit;
}

$currentUserId = $_SESSION['id'];


// รับค่าจาก DataTables
$draw = $_GET['draw'] ?? 1;
$start = $_GET['start'] ?? 0;
$length = $_GET['length'] ?? 5;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;
$orderColumn = $_GET['columns'][$orderColumnIndex]['data'] ?? 's.statusID';
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

// เตรียม SQL หลัก
$sql = "
SELECT 
    a.assetNUM,
    e.employeename,
    s.status
FROM 
    status s 
LEFT JOIN usersanddepartment ud ON s.id = ud.id
LEFT JOIN asset_register a ON s.assetID = a.assetID
LEFT JOIN employee e ON s.employeeID = e.employeeID
WHERE ud.id = :id
";

// เตรียม params
$params = [':id' => $currentUserId];

// เงื่อนไขการค้นหา
if (!empty($searchValue)) {
    $sql .= "
        AND (
            a.assetNUM LIKE :search OR
            e.employeename LIKE :search OR
            s.status LIKE :search
        )
    ";
    $params[':search'] = "%$searchValue%";
}

// คำสั่งนับจำนวนแถวที่กรองแล้ว
$countSql = "
SELECT COUNT(*) 
FROM status s 
LEFT JOIN usersanddepartment ud ON s.id = ud.id
LEFT JOIN asset_register a ON s.assetID = a.assetID
LEFT JOIN employee e ON s.employeeID = e.employeeID
WHERE ud.id = :id
";
if (!empty($searchValue)) {
    $countSql .= "
        AND (
            a.assetID LIKE :search OR
            e.employeename LIKE :search OR
            s.status LIKE :search
        )
    ";
}
$countStmt = $conn->prepare($countSql);
foreach ($params as $key => $val) {
    $countStmt->bindValue($key, $val);
}
$countStmt->execute();
$recordsFiltered = $countStmt->fetchColumn();

// เพิ่มการจัดเรียง และ จำกัดจำนวน
$sql .= " ORDER BY $orderColumn $orderDir LIMIT :start, :length";

$stmt = $conn->prepare($sql);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
$stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ดึงจำนวน record ทั้งหมด (ไม่ใช่แค่ที่ค้นหา)
$totalSql = "
SELECT COUNT(*) 
FROM status s 
LEFT JOIN usersanddepartment ud ON s.id = ud.id
LEFT JOIN asset_register a ON s.assetID = a.assetID
LEFT JOIN employee e ON s.employeeID = e.employeeID
WHERE ud.id = :id
";

$totalStmt = $conn->prepare($totalSql);
$totalStmt->bindValue(':id', $currentUserId);
$totalStmt->execute();
$totalRecords = $totalStmt->fetchColumn();
// ส่งผลลัพธ์ให้ DataTables
echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
]);
