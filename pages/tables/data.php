<?php
include("connectdatabase.php");
header('Content-Type: application/json; charset=utf-8');


// DataTables parameters with validation
$draw = isset($_GET['draw']) ? (int)$_GET['draw'] : 1;
$start = isset($_GET['start']) ? max(0, (int)$_GET['start']) : 0;
$length = isset($_GET['length']) ? max(10, (int)$_GET['length']) : 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColumnIndex = isset($_GET['order'][0]['column']) && is_numeric($_GET['order'][0]['column']) ? (int)$_GET['order'][0]['column'] : 0;
$orderDir = (isset($_GET['order'][0]['dir']) && strtolower($_GET['order'][0]['dir']) === 'desc') ? 'DESC' : 'ASC';

// Column mapping
$columnMap = [
    0 => 'a.assetID',
    1 => 'a.assetNUM',
    2 => 'a.assetTYPE',
    3 => 'a.assetNAME',
    4 => 'a.brand',
    5 => 'a.model',
    6 => 'a.Serial_No',
    7 => 'a.date',
    8 => 'a.source',
    9 => 'a.price',
    10 => 'a.year',
    11 => 'a.contract',
];

$orderColumn = $columnMap[$orderColumnIndex] ?? 'a.assetID';

$baseQuery = "FROM asset_register a WHERE a.is_active = 1";
$params = [];

// Filters
$typeFilter = $_GET['assetTYPE'] ?? '';
$brandFilter = $_GET['brand'] ?? '';
$yearFilter = $_GET['year'] ?? '';

if (!empty($typeFilter)) {
    $baseQuery .= " AND a.assetTYPE = :type ";
    $params[':type'] = $typeFilter;
}
if (!empty($brandFilter)) {
    $baseQuery .= " AND a.brand = :brand ";
    $params[':brand'] = $brandFilter;
}
if (!empty($yearFilter)) {
    $baseQuery .= " AND a.year = :year ";
    $params[':year'] = $yearFilter;
}

// Search
if (!empty($searchValue)) {
    $baseQuery .= " AND (
        a.assetNUM LIKE :search OR
        a.assetTYPE LIKE :search OR
        a.assetNAME LIKE :search OR
        a.brand LIKE :search OR
        a.model LIKE :search OR
        a.Serial_No LIKE :search OR
        a.date LIKE :search OR
        a.source LIKE :search OR
        a.price LIKE :search OR
        a.year LIKE :search OR
        a.contract LIKE :search
    )";
    $params[':search'] = '%' . $searchValue . '%';
}

// Total filtered records
try {
    $stmtFiltered = $conn->prepare("SELECT COUNT(*) $baseQuery");
    $stmtFiltered->execute($params);
    $recordsFiltered = (int)$stmtFiltered->fetchColumn();
} catch (PDOException $e) {
    echo json_encode([
        "draw" => $draw,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => [],
        "error" => "Filter count failed: " . $e->getMessage()
    ]);
    exit;
}

// Final data fetch with ordering and paging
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
        a.source,
        a.price,
        a.year,
        a.contract
    $baseQuery
    ORDER BY $orderColumn $orderDir
    LIMIT $start, $length
";

try {
    $stmt = $conn->prepare($sql);

    // Bind all filter/search parameters
    foreach ($params as $key => &$val) {
        $stmt->bindParam($key, $val);
    }

    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo json_encode([
        "draw" => $draw,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => [],
        "error" => "Data fetch failed: " . $e->getMessage()
    ]);
    exit;
}

// Total unfiltered records
try {
    $totalRecords = (int)$conn->query("SELECT COUNT(*) FROM asset_register WHERE is_active = 1")->fetchColumn();
} catch (PDOException $e) {
    $totalRecords = 0;
}

// Final output
echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $recordsFiltered,
    "data" => $data
]);
