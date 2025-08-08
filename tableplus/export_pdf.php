<?php
require 'D:\xammp\htdocs\FR\AdminLTE-3.2.0\plugins2\vendor\autoload.php';
require 'db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('defaultFont', 'sarabun');
$options->setIsRemoteEnabled(true);
$options->setIsHtml5ParserEnabled(true); // ✅ เพิ่มตัวนี้
$options->setIsFontSubsettingEnabled(true); // ✅ และตัวนี้

$dompdf = new Dompdf($options);

$stmt = $pdo->query("SELECT * FROM employees ORDER BY id ASC");
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);



$fontBase64 = file_get_contents('D:/xammp/htdocs/FR/AdminLTE-3.2.0/font');
$fontBase64 = base64_encode($fontBase64);

$html = '
<style>
    @font-face {
        font-family: "sarabun";
        src: url("data:font/truetype;charset=utf-8;base64,' . $fontBase64 . '") format("truetype");
        font-weight: normal;
        font-style: normal;
    }

    body {
        font-family: "sarabun", sans-serif;
        font-size: 14pt;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #333;
        padding: 8px;
        text-align: center;
    }

    th {
        background-color: #f2f2f2;
    }
</style>


<h2>รายงานรายชื่อพนักงาน</h2>
<h2>Test ภาษาไทย + English</h2>
<table>
    <thead>
        <tr>
            <th>ลำดับ</th>
            <th>ชื่อ-นามสกุล</th>
            <th>อีเมล</th>
            <th>ตำแหน่ง</th>
            <th>เงินเดือน</th>
        </tr>
    </thead>
    <tbody>
';

$i = 1;
foreach ($employees as $emp) {
    $html .= '<tr>
        <td>' . $i++ . '</td>
        <td>' . htmlspecialchars($emp['name']) . '</td>
        <td>' . htmlspecialchars($emp['email']) . '</td>
        <td>' . htmlspecialchars($emp['position']) . '</td>
        <td>' . number_format($emp['salary'], 2) . '</td>
    </tr>';
}

$html .= '</tbody></table>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("employees_report.pdf", ["Attachment" => true]);
exit;
