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
  FROM export_log el
  LEFT JOIN usersanddepartment ud ON el.user_id = ud.id
  WHERE 1
";

$params = [];

if (!empty($searchValue)) {
  $baseQuery .= " AND (
    ud.username LIKE :search OR
    el.file_name LIKE :search OR
    el.export_type LIKE :search OR
    el.description LIKE :search OR
    el.created_at LIKE :search OR
    el.ip_address LIKE :search OR
    el.user_agent LIKE :search 
  )";
  $params[':search'] = "%$searchValue%";
}

$stmt = $conn->prepare("SELECT COUNT(*) $baseQuery");
$stmt->execute($params);
$recordsFiltered = $stmt->fetchColumn();

$sql = "
  SELECT 
    el.created_at,
    ud.username,
    el.file_name,
    el.export_type,
    el.description,
    el.ip_address,
    el.user_agent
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
  