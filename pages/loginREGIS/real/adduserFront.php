<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <meta charset="utf-8">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<h2>Register</h2>
<form id="addUserForm">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Role: <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option> <!-- อย่าเปิดให้เลือกถ้าไม่อยากให้ใครเป็น admin -->
    </select><br><br>
    <button type="submit">สมัครสมาชิก</button>
    
</form>
<a href="admin_dashboard.php">กลับหน้าแรก</a>

<script>
$('#addUserForm').on('submit', function(e){
    e.preventDefault();
    $.ajax({
        url: 'adduser.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res){
            $('#msg').text(res.message).css('color', res.success ? 'green' : 'red');
        }
    });
});
</script>
</body>
</html>
