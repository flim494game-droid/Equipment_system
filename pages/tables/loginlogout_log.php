<?php
include("connectdatabase.php");

$draw = $_GET['draw'] ?? 1;
$start = $_GET['start'] ?? 0;
$length = $_GET['length'] ?? 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;
$orderColumn = $_GET['columns'][$orderColumnIndex]['data'] ?? 'created_at';
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

$baseQuery = "
  FROM loginlogout_log l
  JOIN usersanddepartment ud ON l.id = ud.id
  WHERE 1 = 1
  ";


$params = [];

if (!empty($searchValue)) {
  $baseQuery .= " AND (
    l.created_at LIKE :search OR
    ud.username LIKE :search OR
    l.action LIKE :search OR
    l.ip_address LIKE :search OR
    l.user_agent LIKE :search
  )";
  $params[':search'] = "%$searchValue%";
}

$stmt = $conn->prepare("SELECT COUNT(*) $baseQuery");
$stmt->execute($params);
$recordsFiltered = $stmt->fetchColumn();

$sql = "
  SELECT 
    l.created_at,
    ud.username,
    l.action,
    l.ip_address,
    l.user_agent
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

$totalRecords = $conn->query("SELECT COUNT(*) FROM loginlogout_log")->fetchColumn();

echo json_encode([
  "draw" => intval($draw),
  "recordsTotal" => intval($totalRecords),
  "recordsFiltered" => intval($recordsFiltered),
  "data" => $data
]);
