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
    'employeeID' => 'e.employeeID',
    'employeeNUM' => 'e.employeeNUM',
    'employeename' => 'e.employeename',
    'id' => 'ud.username'
];

$orderColumnKey = $_GET['columns'][$orderColumnIndex]['data'] ?? 'employeeID';
$orderColumn = $columns[$orderColumnKey] ?? 'e.employeeID';

$baseQuery = "
FROM employee e
JOIN usersanddepartment ud ON e.departmentID = ud.id
WHERE e.is_active = 1
";

$params = [];

// Filters
$filterDepartment = $_GET['departmentname'] ?? '';

if (!empty($filterDepartment)) {
    $baseQuery .= " AND ud.username = :departmentname ";
    $params[':departmentname'] = $filterDepartment;
}

// ค้นหา
if (!empty($searchValue)) {
    $baseQuery .= "
        AND (
            e.employeeNUM LIKE :search OR
            e.employeename LIKE :search OR
            ud.username LIKE :search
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
    e.employeeID,
    e.employeeNUM,
    e.employeename,
    ud.id AS departmentID,
    ud.username AS departmentname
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


// นับแถวทั้งหมด
$totalRecords = $conn->query("SELECT COUNT(*) FROM employee WHERE is_active = 1")->fetchColumn();

// ส่งกลับ JSON
echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
]);
