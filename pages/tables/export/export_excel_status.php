<?php
require '..\..\..\plugins2\vendor\autoload.php';
require '../connectdatabase.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;



// สร้างเงื่อนไข filter
$conditions = ['s.is_active = 1'];
$params = [];

if (!empty($_GET['filterDepartment'])) {
    $conditions[] = 'ud.username = :filterDepartment';
    $params[':filterDepartment'] = $_GET['filterDepartment'];
}
if (!empty($_GET['filterStatus'])) {
    $conditions[] = 's.status = :filterStatus';
    $params[':filterStatus'] = $_GET['filterStatus'];
}

$where = implode(' AND ', $conditions);

// ดึงข้อมูลจากฐานข้อมูล
$sql = "SELECT 
    a.assetNUM,
    e.employeename,
    ud.username,
    s.status
    FROM status s
    JOIN asset_register a ON s.assetID = a.assetID
    JOIN employee e ON s.employeeID = e.employeeID
    JOIN usersanddepartment ud ON s.id = ud.id
    WHERE $where
    ORDER BY s.date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

// สร้าง Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// หัวตาราง
$sheet->fromArray(['รหัสครุภัณฑ์', 'ผู้รับผิดชอบ', 'แผนกที่ตั้ง', 'สถานะการใช้งาน'], NULL, 'A1');

// เติมข้อมูลลงในตาราง
$rowNum = 2;
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($data as $row) {
    $sheet->setCellValue('A'.$rowNum, $row['assetNUM']);
    $sheet->setCellValue('B'.$rowNum, $row['employeename']);
    $sheet->setCellValue('C'.$rowNum, $row['username']);
    $sheet->setCellValue('D'.$rowNum, $row['status']);
    $rowNum++;
}


// ปรับขนาดคอลัมน์ให้อัตโนมัติ
foreach (range('A', 'D') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// บันทึก export log
try {
    $userId = $_SESSION['id'] ?? null;
    $fileName = 'status_report_' . date('Ymd_His') . '.xlsx';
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
        ':description' => 'Export รายงานสถานะการใช้งานครุภัณฑ์ (status)',
        ':ip' => $ip,
        ':user_agent' => $userAgent
    ]);
} catch (PDOException $e) {
    // ไม่หยุดแม้จะ insert log ไม่สำเร็จ
}

// ส่งไฟล์ให้ดาวน์โหลด
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
header('Content-Disposition: attachment;filename="' . $fileName . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
