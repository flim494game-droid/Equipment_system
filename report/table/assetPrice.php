<?php
include("connectdatabase.php");

$draw = $_GET['draw'] ?? 1;
$start = $_GET['start'] ?? 0;
$length = $_GET['length'] ?? 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;
$orderColumn = $_GET['columns'][$orderColumnIndex]['data'] ?? 'username';
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

$departmentFilter = $_GET['username'] ?? '';

$params = [];

// filter
$where = "WHERE 1=1";

if (!empty($departmentFilter)) {
    $where .= " AND ud.username = :username";
    $params[':username'] = $departmentFilter;
}

if (!empty($searchValue)) {
    $where .= " AND (
        a.assetID LIKE :search OR
        a.assetNAME LIKE :search OR
        a.assetTYPE LIKE :search OR
        ud.username LIKE :search OR
        a.year LIKE :search
    )";
    $params[':search'] = "%$searchValue%";
}

$countSQL = "
    SELECT COUNT(*) FROM (
        SELECT ud.username
        FROM status s
        JOIN asset_register a ON s.assetID = a.assetID
        JOIN usersanddepartment ud ON s.id = ud.id
        $where
        GROUP BY ud.username
    ) AS temp
";
$stmt = $conn->prepare($countSQL);
$stmt->execute($params);
$recordsFiltered = $stmt->fetchColumn();
//

// ======= ดึงข้อมูลจริง =======
$dataSQL = "
    SELECT 
        ud.username,
        SUM(a.price) AS price
    FROM status s
    JOIN asset_register a ON s.assetID = a.assetID
    JOIN usersanddepartment ud ON s.id = ud.id
    $where
    GROUP BY ud.username
    ORDER BY $orderColumn $orderDir
    LIMIT :start, :length
";
$stmt = $conn->prepare($dataSQL);
foreach ($params as $key => &$val) {
    $stmt->bindParam($key, $val);
}
$stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
$stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ======= นับทั้งหมดโดยไม่กรอง =======
$totalSQL = "
    SELECT COUNT(*) FROM (
        SELECT ud.username
        FROM status s
        JOIN asset_register a ON s.assetID = a.assetID
        JOIN usersanddepartment ud ON s.id = ud.id
        GROUP BY ud.username
    ) AS temp
";
$totalRecords = $conn->query($totalSQL)->fetchColumn();

// ======= ส่งกลับ JSON =======
echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
], JSON_UNESCAPED_UNICODE);
