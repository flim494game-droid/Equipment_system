<?php
require 'config.php';
date_default_timezone_set('Asia/Bangkok');


$stmt = $pdo->query("SELECT * FROM daily_notifications ORDER BY notify_time ASC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($data);
?>
