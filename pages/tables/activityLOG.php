<?php
include("connectdatabase.php");

$draw = $_GET['draw'] ?? 1;
$start = $_GET['start'] ?? 0;
$length = $_GET['length'] ?? 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;
$orderColumn = $_GET['columns'][$orderColumnIndex]['data'] ?? 'created_at';
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

$validColumns = ['created_at', 'username', 'action', 'asset_id', 'message', 'log_level'];
if (!in_array($orderColumn, $validColumns)) {
  $orderColumn = 'created_at';
}

$baseQuery = "
  FROM activity_logs al
  LEFT JOIN usersanddepartment ud ON al.user_id = ud.id
  LEFT JOIN asset_register ar ON al.asset_id = ar.assetID
  WHERE 1
";

$params = [];

if (!empty($searchValue)) {
  $baseQuery .= " AND (
    ud.username LIKE :search OR
    al.action LIKE :search OR
    al.message LIKE :search OR
    al.log_level LIKE :search OR
    al.asset_id LIKE :search OR
    al.created_at LIKE :search
  )";
  $params[':search'] = "%$searchValue%";
}

$stmt = $conn->prepare("SELECT COUNT(*) $baseQuery");
$stmt->execute($params);
$recordsFiltered = $stmt->fetchColumn();

$sql = "
  SELECT 
    al.created_at,
    ud.username,
    al.action,
    al.asset_id,
    al.message,
    al.log_level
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

$totalRecords = $conn->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn();

echo json_encode([
  "draw" => intval($draw),
  "recordsTotal" => intval($totalRecords),
  "recordsFiltered" => intval($recordsFiltered),
  "data" => $data
]);
  