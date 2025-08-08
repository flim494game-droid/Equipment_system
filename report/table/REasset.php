<?php
include("connectdatabase.php");

header('Content-Type: application/json');

// DataTables params
$draw = $_GET['draw'] ?? 1;
$start = $_GET['start'] ?? 0;
$length = $_GET['length'] ?? 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

// ป้องกัน SQL Injection
$columnsMap = [
    'assetNUM' => 'a.assetNUM',
    'assetNAME' => 'a.assetNAME',
    'assetTYPE' => 'a.assetTYPE',
    'username' => 'ud.username',
    'year' => 'a.year',
];

$requestedColumn = $_GET['columns'][$orderColumnIndex]['data'] ?? 'assetNUM';
$orderColumn = $columnsMap[$requestedColumn] ?? 'a.assetID';

// Base query
$baseQuery = "
    FROM status s
    JOIN asset_register a ON s.assetID = a.assetID
    JOIN usersanddepartment ud ON s.id = ud.id
    WHERE s.is_active = 1
    
";

$params = [];

$yearFilter = $_GET['year'] ?? '';
$typeFilter = $_GET['assetTYPE'] ?? '';
$userFilter = $_GET['username'] ?? '';

if (!empty($yearFilter)) {
    $baseQuery .= " AND a.year = :year ";
    $params[':year'] = $yearFilter;
}
if (!empty($typeFilter)) {
    $baseQuery .= " AND a.assetTYPE = :type ";
    $params[':type'] = $typeFilter;
}
if (!empty($userFilter)) {
    $baseQuery .= " AND ud.username = :username ";
    $params[':username'] = $userFilter;
}


// Search
if (!empty($searchValue)) {
    $baseQuery .= "
        AND (
            a.assetNUM LIKE :search OR
            a.assetNAME LIKE :search OR
            a.assetTYPE LIKE :search OR
            ud.username LIKE :search OR
            a.year LIKE :search
        )
    ";
    $params[':search'] = "%$searchValue%";
}

// Count filtered
$stmt = $conn->prepare("SELECT COUNT(*) $baseQuery");
$stmt->execute($params);
$recordsFiltered = $stmt->fetchColumn();

// Fetch data
$sql = "
    SELECT a.assetNUM, a.assetNAME, a.assetTYPE, ud.username, a.year
    $baseQuery
    ORDER BY $orderColumn $orderDir
    LIMIT :start, :length
";

$stmt = $conn->prepare($sql);
foreach ($params as $key => &$val) {
    $stmt->bindParam($key, $val);
}
$stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
$stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count total
$totalStmt = $conn->prepare("
    SELECT COUNT(*) 
    FROM status s
    JOIN asset_register a ON s.assetID = a.assetID
    JOIN usersanddepartment ud ON s.id = ud.id
    WHERE s.is_active = 1
");
$totalStmt->execute();
$totalRecords = $totalStmt->fetchColumn();

// Return response
echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
]);
?>
