<?php
require '..\..\..\plugins2\vendor\autoload.php';
require '../connectdatabase.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;



$stmt = $conn->query("SELECT 
    r.change_time,
    a.assetID,
    r.old_employee_name,
    r.new_employee_name,
    r.old_position_name,
    r.new_position_name
    FROM  responsible_changes r
    JOIN asset_register a ON r.assetID = a.assetID
    WHERE 1");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->fromArray(['เวลา', 'รหัสครุภัณฑ์', 'ผู้รับผืดชอบเก่า', 'ผู้รับผิดชอบใหม่', 'ตำแหน่งเก่า', 'ตำแหน่งใหม่'], NULL, 'A1');

$row = 2;
while ($emp = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sheet->setCellValue('A'.$row, $emp['change_time']);
    $sheet->setCellValue('B'.$row, $emp['assetID']);
    $sheet->setCellValue('C'.$row, $emp['old_employee_name']);
    $sheet->setCellValue('D'.$row, $emp['new_employee_name']);
    $sheet->setCellValue('E'.$row, $emp['old_position_name']);
    $sheet->setCellValue('F'.$row, $emp['new_position_name']);
    $row++;
}

// ปรับขนาดคอลัมน์ให้อัตโนมัติ
foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ✅ บันทึก export log
try {
    $userId = $_SESSION['id'] ?? null; // ถ้ามี session user
    $fileName = 'ประวัติการโอนย้าย_' . date('Ymd_His') . '.xlsx';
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
        ':description' => 'Export ประวัติการโอนย้าย (activity_logs)',
        ':ip' => $ip,
        ':user_agent' => $userAgent
    ]);
} catch (PDOException $e) {
    // Logging ล้มเหลวไม่ควรหยุดการดาวน์โหลด
}

// ✅ ส่งไฟล์ให้ผู้ใช้ดาวน์โหลด
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
header('Content-Disposition: attachment;filename="' . $fileName . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
