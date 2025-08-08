<?php

session_start(); // อย่าลืมเรียก session ก่อนใช้
require '../../plugins2/vendor/autoload.php';
require 'connectdatabase.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// ✅ ดึง user id จาก session
$userId = $_SESSION['id'] ?? null;

// กรองข้อมูลตาม filter
$conditions = ['s.is_active = 1'];
$params = [];

if (!empty($_GET['yearFilter'])) {
    $conditions[] = 'a.year = :yearFilter';
    $params[':yearFilter'] = $_GET['yearFilter'];
}
if (!empty($_GET['typeFilter'])) {
    $conditions[] = 'a.assetTYPE = :typeFilter';
    $params[':typeFilter'] = $_GET['typeFilter'];
}
if (!empty($_GET['userFilter'])) {
    $conditions[] = 'ud.username = :userFilter';
    $params[':userFilter'] = $_GET['userFilter'];
}

$where = implode(' AND ', $conditions);
$stmt = $conn->prepare("
    SELECT a.assetNUM, a.assetNAME, a.assetTYPE, ud.username, a.year
    FROM status s
    JOIN asset_register a ON s.assetID = a.assetID 
    JOIN usersanddepartment ud ON s.id = ud.id
    WHERE $where
    ORDER BY a.assetNUM
");

$stmt->execute($params);
// กรองข้อมูลตาม filter


// ✅ สร้าง Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->fromArray(['หมายเลขเลขครุภัณฑ์', 'ชื่อครุภัณต์', 'ประเภทครุภัณต์', 'แผนก', 'ปีงบประมาณ'], NULL, 'A1');

$row = 2;
while ($emp = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sheet->setCellValue('A'.$row, $emp['assetNUM']);
    $sheet->setCellValue('B'.$row, $emp['assetNAME']);
    $sheet->setCellValue('C'.$row, $emp['assetTYPE']);
    $sheet->setCellValue('D'.$row, $emp['username']);
    $sheet->setCellValue('E'.$row, $emp['year']);
    $row++;
}

// ✅ ปรับขนาดคอลัมน์
foreach (range('A', 'E') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ✅ ตั้งชื่อไฟล์
$fileName = 'รายงานครุภัณต์คอมพิวเตอร์' . date('Ymd_His') . '.xlsx';

// ✅ บันทึกลง export_log
try {
    $logSql = "INSERT INTO export_log 
        (user_id, file_name, export_type, description, ip_address, user_agent) 
        VALUES 
        (:user_id, :file_name, :export_type, :description, :ip_address, :user_agent)";

    $stmtLog = $conn->prepare($logSql);
    $stmtLog->execute([
        ':user_id'     => $userId,
        ':file_name'   => $fileName,
        ':export_type' => 'excel',
        ':description' => 'Export รายงานครุภัณต์คอมพิวเตอร์',
        ':ip_address'  => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        ':user_agent'  => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
    ]);
} catch (PDOException $e) {
    error_log("Export log error: " . $e->getMessage());
}

// ✅ ส่งไฟล์ให้ดาวน์โหลด
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
header('Content-Disposition: attachment;filename="' . $fileName . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;


