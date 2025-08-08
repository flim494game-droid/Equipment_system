<?php
include("connectdatabase.php");

// DataTables parameters
$draw = $_GET['draw'] ?? 1;
$start = $_GET['start'] ?? 0;
$length = $_GET['length'] ?? 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;
$orderColumn = $_GET['columns'][$orderColumnIndex]['data'] ?? 'status';
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';
$userFilter = $_GET['username'] ?? '';

// ✅ Sanitize column names to prevent SQL injection
$validColumns = ['assetNUM', 'assetNAME', 'username', 'status'];
$validDirections = ['asc', 'desc'];
if (!in_array($orderColumn, $validColumns)) {
    $orderColumn = 'status';
}
if (!in_array($orderDir, $validDirections)) {
    $orderDir = 'asc';
}

// Base query with joins
$baseQuery = "
    FROM 
        status s
    JOIN asset_register a ON s.assetID = a.assetID
    JOIN usersanddepartment ud ON s.id = ud.id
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

// Count filtered records
$stmt = $conn->prepare("SELECT COUNT(*) $baseQuery");
$stmt->execute($params);
$recordsFiltered = $stmt->fetchColumn();

// Fetch data with limit and order
$sql = "
    SELECT 
        a.assetNUM,
        a.assetNAME,
        ud.username,
        s.status
    $baseQuery
    ORDER BY $orderColumn $orderDir
    LIMIT :start, :length
";
$stmt = $conn->prepare($sql);

// Bind parameters
foreach ($params as $key => &$val) {
    $stmt->bindParam($key, $val);
}
$stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
$stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count all records (no filter)
$totalRecords = $conn->query("SELECT COUNT(*) FROM status")->fetchColumn();

// Return JSON response
echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
]);
