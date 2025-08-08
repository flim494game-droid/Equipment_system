<?php
include("connectdatabase.php");

$draw = $_GET['draw'] ?? 1;
$start = $_GET['start'] ?? 0;
$length = $_GET['length'] ?? 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;
$orderColumn = $_GET['columns'][$orderColumnIndex]['data'] ?? 'change_time';
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

$baseQuery = "
    FROM  responsible_changes r
    JOIN asset_register a ON r.assetID = a.assetID
  ";


$params = [];

if (!empty($searchValue)) {
  $baseQuery .= " AND (
    r.chamge_time LIKE :search OR
    a.assetID LIKE :search OR
    r.old_employee_name LIKE :search OR
    r.new_employee_name LIKE :search OR
    r.old_position_name LIKE :search OR
    r.new_position_name LIKE :search
  )";
  $params[':search'] = "%$searchValue%";
}

$stmt = $conn->prepare("SELECT COUNT(*) $baseQuery");
$stmt->execute($params);
$recordsFiltered = $stmt->fetchColumn();

$sql = "
    SELECT 
    r.change_time,
    a.assetID,
    r.old_employee_name,
    r.new_employee_name,
    r.old_position_name,
    r.new_position_name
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

$totalRecords = $conn->query("SELECT COUNT(*) FROM responsible_changes")->fetchColumn();

echo json_encode([
  "draw" => intval($draw),
  "recordsTotal" => intval($totalRecords),
  "recordsFiltered" => intval($recordsFiltered),
  "data" => $data
]);
