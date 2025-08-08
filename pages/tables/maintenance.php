<?php
include("connectdatabase.php");

$draw = $_GET['draw'] ?? 1;
$start = $_GET['start'] ?? 0;
$length = $_GET['length'] ?? 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

// White-list mapping
$columns = [
    'maintenanceID' => 'm.maintenanceID',
    'assetNUM' => 'a.assetNUM',
    'assetNAME' => 'a.assetNAME',
    'mainDATE' => 'm.mainDATE',
    'checklist' => 'm.checklist',
    'situation' => 'm.situation',
    'maintenanceLIST' => 'm.maintenanceLIST',
    'result' => 'm.result'
];

$orderColumnKey = $_GET['columns'][$orderColumnIndex]['data'] ?? 'maintenanceID';
$orderColumn = $columns[$orderColumnKey] ?? 'm.maintenanceID';

$baseQuery = "
FROM maintenance m
JOIN asset_register a ON m.assetID = a.assetID
WHERE m.is_active = 1
";

$params = [];

// ค้นหา
if (!empty($searchValue)) {
    $baseQuery .= "
        AND (
            m.maintenanceID LIKE :search OR
            a.assetNUM LIKE :search OR
            a.assetNAME LIKE :search OR
            m.mainDATE LIKE :search OR
            m.checklist LIKE :search OR
            m.situation LIKE :search OR
            m.maintenanceLIST LIKE :search OR
            m.result LIKE :search
        )
    ";
    $params[':search'] = "%$searchValue%";
}

// นับแถวที่กรองแล้ว
$stmt = $conn->prepare("SELECT COUNT(*) $baseQuery");
$stmt->execute($params);
$recordsFiltered = $stmt->fetchColumn();

// ดึงข้อมูล
$sql = "
SELECT 
    m.maintenanceID,
    m.assetID,
    a.assetNUM,
    a.assetNAME,
    m.mainDATE,
    m.checklist,
    m.situation,
    m.maintenanceLIST,
    m.result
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

// รูปแบบวันที่
foreach ($data as &$row) {
    $row['mainDATE'] = date('Y-m-d H:i', strtotime($row['mainDATE']));
}

// นับแถวทั้งหมด
$totalRecords = $conn->query("SELECT COUNT(*) FROM maintenance WHERE is_active = 1")->fetchColumn();

// ส่งกลับ JSON
echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
]);
