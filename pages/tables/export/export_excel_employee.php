<?php

require '../../../plugins2/vendor/autoload.php';
require '../connectdatabase.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// กรองข้อมูลตาม filter
$conditions = ['e.is_active = 1'];
$params = [];

if (!empty($_GET['filterDepartment'])) {
    $conditions[] = 'ud.username = :filterDepartment';
    $params[':filterDepartment'] = $_GET['filterDepartment'];
}

$where = implode(' AND ', $conditions);
$stmt = $conn->prepare("
    SELECT
        e.employeeNUM,
        e.employeename,
        ud.username
    FROM employee e
    JOIN usersanddepartment ud ON e.departmentID = ud.id
    WHERE $where
    ORDER BY e.employeeID");
$stmt->execute($params);
// กรองข้อมูลตาม filter


$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->fromArray(['รหัสพนักงาน', 'ชื่อพนักงาน', 'แผนก'], NULL, 'A1');

$row = 2;
while ($emp = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sheet->setCellValue('A' . $row, $emp['employeeNUM']);
    $sheet->setCellValue('B' . $row, $emp['employeename']);
    $sheet->setCellValue('C' . $row, $emp['username']);
    $row++;
}

foreach (range('A', 'C') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

try {
    $userId = $_SESSION['id'] ?? null;
    $fileName = 'employee_report_' . date('Ymd_His') . '.xlsx';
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
        ':description' => 'Export รายชื่อพนักงาน',
        ':ip' => $ip,
        ':user_agent' => $userAgent
    ]);
} catch (PDOException $e) {
    // ไม่หยุดการทำงาน
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $fileName . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
