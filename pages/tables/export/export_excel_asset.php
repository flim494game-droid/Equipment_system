<?php
require '../../../plugins2/vendor/autoload.php';
require '../connectdatabase.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;



// กรองข้อมูลตาม filter
$conditions = ['is_active = 1'];
$params = [];

if (!empty($_GET['filterType'])) {
    $conditions[] = 'assetTYPE = :filterType';
    $params[':filterType'] = $_GET['filterType'];
}
if (!empty($_GET['filterBrand'])) {
    $conditions[] = 'brand = :filterBrand';
    $params[':filterBrand'] = $_GET['filterBrand'];
}
if (!empty($_GET['filterYear'])) {
    $conditions[] = 'year = :filterYear';
    $params[':filterYear'] = $_GET['filterYear'];
}

$where = implode(' AND ', $conditions);
$stmt = $conn->prepare("
    SELECT assetID, assetNUM, assetTYPE, assetNAME, brand, model, Serial_No, date, source, price, year 
    FROM asset_register 
    WHERE $where
    ORDER BY date
");
$stmt->execute($params);
// กรองข้อมูลตาม filter

// ✅ สร้างไฟล์ Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->fromArray(
    ['รหัสครุภัณฑ์', 'หมายเลขครุภัณฑ์', 'ประเภทครุภัณฑ์', 'ชื่อครุภัณฑ์', 'ยี่ห้อ', 'รุ่น', 'Serial_No', 'วันที่ได้รับ', 'แหล่งที่มา', 'ราคา', 'ปีที่รับ'],
    NULL,
    'A1'
);

$row = 2;
while ($emp = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sheet->fromArray(array_values($emp), NULL, "A$row");
    $row++;
}

foreach (range('A', 'K') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ✅ Log export
try {
    $userId = $_SESSION['id'] ?? null;
    $fileName = 'asset_report_' . date('Ymd_His') . '.xlsx';
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

    $descParts = [];
    if (!empty($_GET['type'])) $descParts[] = 'ประเภท: ' . $_GET['type'];
    if (!empty($_GET['brand'])) $descParts[] = 'ยี่ห้อ: ' . $_GET['brand'];
    if (!empty($_GET['year'])) $descParts[] = 'ปี: ' . $_GET['year'];
    $description = 'Export ข้อมูลทะเบียนครุภัณฑ์';
    if ($descParts) $description .= ' (' . implode(', ', $descParts) . ')';

    $logStmt = $conn->prepare("
        INSERT INTO export_log (user_id, file_name, export_type, description, ip_address, user_agent)
        VALUES (:user_id, :file_name, :export_type, :description, :ip, :user_agent)
    ");
    $logStmt->execute([
        ':user_id' => $userId,
        ':file_name' => $fileName,
        ':export_type' => 'excel',
        ':description' => $description,
        ':ip' => $ip,
        ':user_agent' => $userAgent
    ]);
} catch (PDOException $e) {
    // log fail = do nothing
}

// ✅ ส่งไฟล์
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
header("Content-Disposition: attachment; filename=\"$fileName\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
