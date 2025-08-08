<?php
$servername = "127.0.0.1";
$username = "root";
$password = "673190100";
$port = "3307";
try{
    $conn = new PDO("mysql:host=$servername:$port;dbname=computer_equipment;charset=utf8",$username,$password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    echo"Connection failed: ", $e->getMessage();
}

// DataTables params
$draw = $_GET['draw'] ?? 1;
$start = $_GET['start'] ?? 0;
$length = $_GET['length'] ?? 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;   
$orderColumn = $_GET['columns'][$orderColumnIndex]['data'] ?? 'a.assetID';
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

// คำสั่ง SQL JOIN
$baseQuery = "
    FROM 
        asset_register a
    WHERE 1
    ";

$params = [];

// ค้นหา
if (!empty($searchValue)) {
    $baseQuery .= "
        AND (
            m.maintenanceID LIKE :search OR
            a.assetID LIKE :search OR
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

// ดึงข้อมูลจริง
$sql = "
SELECT 
    a.assetID,
    a.assetNUM,
    a.assetTYPE,
    a.assetNAME,
    a.brand,
    a.model,
    a.Serial_No,
    a.date,
    a.`source`,
    a.price,
    a.`year`,
    a.contract
$baseQuery
ORDER BY $orderColumn $orderDir
LIMIT :start, :length
";


$stmt = $conn->prepare($sql);

// bind ตัวแปรค้นหา
foreach ($params as $key => &$val) {
    $stmt->bindParam($key, $val);
}
$stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
$stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// นับแถวทั้งหมด
$totalRecords = $conn->query("SELECT COUNT(*) FROM asset_register")->fetchColumn();

// ส่งข้อมูลกลับให้ DataTables
echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
]);
