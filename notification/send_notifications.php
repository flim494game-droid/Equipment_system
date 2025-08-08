<?php
require 'config.php';
date_default_timezone_set('Asia/Bangkok');


$now = date('H:i');
 
$stmt = $pdo->prepare("SELECT * FROM daily_notifications WHERE notify_time LIKE :time AND sent = 0");
$stmt->execute([':time' => $now . '%']);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($notifications as $note) {
    $message = $note['message'];
    $url = "https://api.telegram.org/bot" . BOT_TOKEN . "/sendMessage";
    $data = ['chat_id' => CHAT_ID, 'text' => $message];
    file_get_contents($url . '?' . http_build_query($data));

    $update = $pdo->prepare("UPDATE daily_notifications SET sent = 1 WHERE id = :id");
    $update->execute([':id' => $note['id']]);
}

file_put_contents("log.txt", date('Y-m-d H:i:s') . " ส่งแล้ว: " . $message . "\n", FILE_APPEND);


?>
