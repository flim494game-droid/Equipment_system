<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
<h2>ยินดีต้อนรับ, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h2>
<p>บทบาทของคุณคือ: <?php echo htmlspecialchars($_SESSION['role']); ?></p>
<a href="logout.php">Logout</a>
</body>
</html>
