<?php
include("connectdatabase.php");

$draw = $_GET['draw'] ?? 1;
$start = $_GET['start'] ?? 0;
$length = $_GET['length'] ?? 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;
$orderColumn = $_GET['columns'][$orderColumnIndex]['data'] ?? 'u.id';
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

$baseQuery = "
FROM usersanddepartment u
WHERE is_active = 1
";

$params = [];

$stmt = $conn->prepare("SELECT COUNT(*) $baseQuery");
$stmt->execute($params);
$recordsFiltered = $stmt->fetchColumn();

$sql = "
SELECT 
    u.id,
    u.username,
    u.created_at,
    u.role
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

// เพิ่มปุ่มจัดการ
foreach ($data as &$row) {
    $row['manage'] = '
        <button class="btn btn-danger btn-sm" onclick="confirmDeleteUser(' . $row['id'] . ', \'' . htmlspecialchars($row['username'], ENT_QUOTES) . '\')">
            <i class="fas fa-trash"></i> ลบ
        </button>
        <button class="btn btn-sm btn-warning" onclick="showResetPasswordModal(' . $row['id'] . ', \'' . htmlspecialchars($row['username'], ENT_QUOTES) . '\')">
            รีเซ็ตรหัสผ่าน
        </button>
    ';
}

$totalRecords = $conn->query("SELECT COUNT(*) FROM usersanddepartment")->fetchColumn();

echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
]);
