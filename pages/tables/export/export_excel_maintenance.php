<?php
require '..\..\..\plugins2\vendor\autoload.php';
require '../connectdatabase.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;



// ดึงข้อมูลการซ่อมบำรุง
$stmt = $conn->query("SELECT 
    m.maintenanceID,
    a.assetID,
    a.assetNAME,
    m.mainDATE,
    m.checklist,
    m.situation,
    m.maintenanceLIST,
    m.result
    FROM maintenance m
    JOIN asset_register a ON m.assetID = a.assetID
    WHERE m.is_active = 1");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->fromArray(['รหัสการซ่อมบำรุง', 'รหัสครุภัณฑ์', 'ชื่อครุภัณฑ์', 'วันที่ตรวจสอบ', 'รายการตรวจสอบ', 'สถานะการทำงาน', 'รายการแจ้งซ่อม', 'ผลการตรวจสอบ'], NULL, 'A1');

$row = 2;
while ($emp = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sheet->setCellValue('A' . $row, $emp['maintenanceID']);
    $sheet->setCellValue('B' . $row, $emp['assetID']);
    $sheet->setCellValue('C' . $row, $emp['assetNAME']);
    $sheet->setCellValue('D' . $row, $emp['mainDATE']);
    $sheet->setCellValue('E' . $row, $emp['checklist']);
    $sheet->setCellValue('F' . $row, $emp['situation']);
    $sheet->setCellValue('G' . $row, $emp['maintenanceLIST']);
    $sheet->setCellValue('H' . $row, $emp['result']);
    $row++;
}

// ปรับขนาดคอลัมน์ให้อัตโนมัติ
foreach (range('A', 'H') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ✅ บันทึก export log
try {
    $userId = $_SESSION['id'] ?? null;
    $fileName = 'maintenance_report_' . date('Ymd_His') . '.xlsx';
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

    $logStmt = $conn->prepare("
        INSERT INTO export_log (user_id, file_name, export_type, description, ip_address, user_agent)
        VALUES (:user_id, :file_name, :export_type, :description, :ip, :user_agent)
    ");
    $logStmt->execute([
        ':user_id' => $userId,
        ':file_name' => $fileName,
        ':export_type' => 'excel',
        ':description' => 'Export รายงานการซ่อมบำรุง (maintenance)',
        ':ip' => $ip,
        ':user_agent' => $userAgent
    ]);
} catch (PDOException $e) {
    // ถ้าบันทึก log ล้มเหลว ไม่หยุดการ export
}

// ✅ ส่งไฟล์ Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
header('Content-Disposition: attachment;filename="' . $fileName . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
