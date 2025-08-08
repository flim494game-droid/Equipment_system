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

if (!empty($_GET['departmentFilter'])) {
    $conditions[] = 'ud.username = :departmentFilter';
    $params[':departmentFilter'] = $_GET['departmentFilter'];
}

$where = implode(' AND ', $conditions);
$stmt = $conn->prepare("
    SELECT ud.username, SUM(a.price) AS total_price 
    FROM status s
    JOIN asset_register a ON s.assetID = a.assetID
    JOIN usersanddepartment ud ON s.id = ud.id
    WHERE $where
    GROUP BY ud.username
");

$stmt->execute($params);
// กรองข้อมูลตาม filter


// ✅ สร้าง Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->fromArray(['แผนก', 'ราคารวม'], NULL, 'A1');

$row = 2;
while ($emp = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sheet->setCellValue('A'.$row, $emp['username']);
    $sheet->setCellValue('B'.$row, $emp['total_price']);
    $row++;
}

// ✅ ปรับขนาดคอลัมน์
foreach (range('A', 'B') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ✅ ตั้งชื่อไฟล์
$fileName = 'price_report_' . date('Ymd_His') . '.xlsx';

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
        ':description' => 'Export รายงานราคารวมตามแผนก',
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
