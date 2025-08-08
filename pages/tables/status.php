<?php
include("connectdatabase.php");

$draw = isset($_GET['draw']) ? intval($_GET['draw']) : 1;
$start = isset($_GET['start']) ? intval($_GET['start']) : 0;
$length = isset($_GET['length']) ? intval($_GET['length']) : 10;
$searchValue = isset($_GET['search']['value']) ? $_GET['search']['value'] : '';

// กำหนดให้เรียงตาม date เสมอจากใหม่ไปเก่า
$orderColumn = 's.date';
$orderDir = 'DESC';

// Mapping column names from DataTables to actual DB columns (with aliases)
$columnsMap = [
  'assetNUM' => 'a.assetNUM',
  'employeename' => 'e.employeename',
  'username' => 'ud.username',
  'status' => 's.status',
  'statusID' => 's.statusID'
];

// Base SQL with joins
$baseQuery = "
  FROM status s
  JOIN asset_register a ON s.assetID = a.assetID
  JOIN usersanddepartment ud ON s.id = ud.id
  JOIN employee e ON s.employeeID = e.employeeID
  WHERE s.is_active = 1
";

$params = [];
// Filters
$usernameFilter = $_GET['username'] ?? '';
$statusFilter = $_GET['status'] ?? '';

if (!empty($usernameFilter)) {
    $baseQuery .= " AND ud.username = :username ";
    $params[':username'] = $usernameFilter;
}
if (!empty($statusFilter)) {
    $baseQuery .= " AND s.status = :status ";
    $params[':status'] = $statusFilter;
}

if (!empty($searchValue)) {
  $baseQuery .= " AND (
    a.assetNUM LIKE :search OR
    e.employeename LIKE :search OR
    ud.username LIKE :search OR
    s.status LIKE :search
  )";
  $params[':search'] = "%$searchValue%";
}

// Get filtered count
$stmt = $conn->prepare("SELECT COUNT(*) $baseQuery");
$stmt->execute($params);
$recordsFiltered = $stmt->fetchColumn();

// Get total count (without filters)
$stmtTotal = $conn->prepare("SELECT COUNT(*) FROM status WHERE is_active = 1");
$stmtTotal->execute();
$totalRecords = $stmtTotal->fetchColumn();

// Prepare main data query
$sql = "
  SELECT 
    s.statusID,
    a.assetID,
    a.assetNUM,
    e.employeeID,
    e.employeename,
    ud.id AS departmentID,
    ud.username,
    s.status,
    s.date
  $baseQuery
  ORDER BY $orderColumn $orderDir
  LIMIT :start, :length
";

$stmt = $conn->prepare($sql);
foreach ($params as $key => $val) {
  $stmt->bindValue($key, $val, PDO::PARAM_STR);
}
$stmt->bindValue(':start', $start, PDO::PARAM_INT);
$stmt->bindValue(':length', $length, PDO::PARAM_INT);
$stmt->execute();

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ส่งข้อมูล JSON กลับไปให้ DataTables
echo json_encode([
  "draw" => $draw,
  "recordsTotal" => intval($totalRecords),
  "recordsFiltered" => intval($recordsFiltered),
  "data" => $data
]);
