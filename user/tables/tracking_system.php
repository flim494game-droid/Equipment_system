<?php
include("../databaseconnect.php");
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
$length = $_GET['length'] ?? 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;
$orderColumn = $_GET['columns'][$orderColumnIndex]['data'] ?? 'r.request_id';
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

// SQL JOIN พร้อมกรองตาม user_id
$baseQuery = "
FROM 
    request r 
LEFT JOIN
    usersanddepartment ud ON r.id = ud.id
WHERE 
    ud.id = :id
";

$params = [':id' => $currentUserId];

// เงื่อนไขการค้นหา
$searchClause = '';
if (!empty($searchValue)) {
    $searchClause = "
        AND (
            r.type LIKE :search OR
            r.location LIKE :search OR
            r.problem LIKE :search OR
            r.status LIKE :search OR
            r.date LIKE :search
        )
    ";
    $params[':search'] = "%$searchValue%";
}

$baseQuery .= $searchClause;


// นับแถวที่กรองแล้ว
$stmt = $conn->prepare("SELECT COUNT(*) $baseQuery");
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->execute();
$recordsFiltered = $stmt->fetchColumn();

// ดึงข้อมูลจริง
$sql = "
SELECT 
    r.request_id,
    r.date,
    r.type,
    r.location,
    r.problem,
    r.status,
    ud.username
$baseQuery
ORDER BY $orderColumn $orderDir
LIMIT :start, :length
";

$stmt = $conn->prepare($sql);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
$stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// นับจำนวนทั้งหมดเฉพาะของผู้ใช้
$totalRecordsStmt = $conn->prepare("SELECT COUNT(*) FROM request WHERE id = :id");
$totalRecordsStmt->execute([':id' => $currentUserId]);
$totalRecords = $totalRecordsStmt->fetchColumn();

// ส่งกลับให้ DataTables
echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
]);