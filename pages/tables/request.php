<?php
include("connectdatabase.php");

$draw = isset($_GET['draw']) ? intval($_GET['draw']) : 1;
$start = isset($_GET['start']) ? intval($_GET['start']) : 0;
$length = isset($_GET['length']) ? intval($_GET['length']) : 10;
$searchValue = isset($_GET['search']['value']) ? $_GET['search']['value'] : '';
$orderColumnIndex = isset($_GET['order'][0]['column']) ? intval($_GET['order'][0]['column']) : 0;
$orderDir = isset($_GET['order'][0]['dir']) && in_array(strtolower($_GET['order'][0]['dir']), ['asc','desc']) ? $_GET['order'][0]['dir'] : 'asc';

// Mapping column index to actual column names in request table
$columns = ['request_id', 'date', 'type', 'Location', 'problem', 'status', 'id'];
$orderColumn = $columns[$orderColumnIndex] ?? 'request_id';

// Build WHERE clause if search is provided
$where = "WHERE r.status = 'notDone'"; // กรองเฉพาะ status notDone
$params = [];
if (!empty($searchValue)) {
    $where = "WHERE 
        r.request_id LIKE :search OR
        r.date LIKE :search OR
        r.type LIKE :search OR
        r.Location LIKE :search OR
        r.problem LIKE :search OR
        r.status LIKE :search OR
        ud.username LIKE :search";
    $params[':search'] = "%$searchValue%";
}

// Get total records (without filter)
$stmtTotal = $conn->prepare("SELECT COUNT(*) FROM request");
$stmtTotal->execute();
$totalRecords = $stmtTotal->fetchColumn();

// Get filtered records
$stmtFiltered = $conn->prepare("SELECT COUNT(*) FROM request r $where");
$stmtFiltered->execute($params);
$recordsFiltered = $stmtFiltered->fetchColumn();

// Main data query
$sql = "SELECT 
    r.request_id, r.date, r.type, r.Location, r.problem, r.status, ud.username 
FROM request r 
JOIN usersanddepartment ud ON r.id = ud.id
$where 
ORDER BY $orderColumn $orderDir 
LIMIT :start, :length";


$stmt = $conn->prepare($sql);

// Bind values
foreach ($params as $key => &$val) {
    $stmt->bindParam($key, $val, PDO::PARAM_STR);
}
$stmt->bindValue(':start', $start, PDO::PARAM_INT);
$stmt->bindValue(':length', $length, PDO::PARAM_INT);
$stmt->execute();

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Return JSON
echo json_encode([
    "draw" => $draw,
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
]);
