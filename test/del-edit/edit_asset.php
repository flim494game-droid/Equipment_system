<?php
$servername = "127.0.0.1";
$username = "root";
$password = "673190100";
$port = "3307";

try {
    $conn = new PDO("mysql:host=$servername:$port;dbname=computer_equipment;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$assetID = $_GET['id'] ?? '';

if (!$assetID) {
    die("ไม่พบรหัสครุภัณฑ์");
}

// ถ้ามีการ submit form ให้ update ข้อมูล
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assetNUM = $_POST['assetNUM'] ?? '';
    $assetTYPE = $_POST['assetTYPE'] ?? '';
    $assetNAME = $_POST['assetNAME'] ?? '';
    $brand = $_POST['brand'] ?? '';
    $model = $_POST['model'] ?? '';
    $Serial_No = $_POST['Serial_No'] ?? '';
    $date = $_POST['date'] ?? '';
    $source = $_POST['source'] ?? '';
    $price = $_POST['price'] ?? '';
    $year = $_POST['year'] ?? '';
    $contract = $_POST['contract'] ?? '';

    $stmt = $conn->prepare("UPDATE asset_register SET 
        assetNUM = :assetNUM,
        assetTYPE = :assetTYPE,
        assetNAME = :assetNAME,
        brand = :brand,
        model = :model,
        Serial_No = :Serial_No,
        date = :date,
        `source` = :source,
        price = :price,
        `year` = :year,
        contract = :contract
        WHERE assetID = :assetID
    ");

    $stmt->bindParam(':assetNUM', $assetNUM);
    $stmt->bindParam(':assetTYPE', $assetTYPE);
    $stmt->bindParam(':assetNAME', $assetNAME);
    $stmt->bindParam(':brand', $brand);
    $stmt->bindParam(':model', $model);
    $stmt->bindParam(':Serial_No', $Serial_No);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':source', $source);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':year', $year);
    $stmt->bindParam(':contract', $contract);
    $stmt->bindParam(':assetID', $assetID);

    if ($stmt->execute()) {
        echo "<script>alert('อัปเดตข้อมูลเรียบร้อยแล้ว'); window.location.href='your_main_page.php';</script>";
        exit;
    } else {
        echo "<div class='alert alert-danger'>เกิดข้อผิดพลาดในการอัปเดตข้อมูล</div>";
    }
}

// ดึงข้อมูลครุภัณฑ์เพื่อแสดงในฟอร์ม
$stmt = $conn->prepare("SELECT * FROM asset_register WHERE assetID = :assetID");
$stmt->bindParam(':assetID', $assetID);
$stmt->execute();
$asset = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$asset) {
    die("ไม่พบข้อมูลครุภัณฑ์นี้");
}
?>?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขครุภัณฑ์ รหัส <?php echo htmlspecialchars($assetID); ?></title>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
    background-color: #f8f9fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  .container {
    max-width: 720px;
    margin-top: 40px;
    background: #fff;
    padding: 30px 40px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgb(0 0 0 / 0.1);
  }
  h1 {
    margin-bottom: 30px;
    font-weight: 600;
  }
</style>
</head>
<body>

<div class="container">
  <h1><i class="bi bi-pencil-square"></i> แก้ไขครุภัณฑ์ รหัส <?php echo htmlspecialchars($assetID); ?></h1>

  <form method="POST" novalidate>
    <div class="mb-3">
      <label for="assetNUM" class="form-label">หมายเลขครุภัณฑ์</label>
      <input type="text" class="form-control" id="assetNUM" name="assetNUM" required
        value="<?php echo htmlspecialchars($asset['assetNUM']); ?>">
    </div>

    <div class="mb-3">
      <label for="assetTYPE" class="form-label">ประเภทครุภัณฑ์</label>
      <input type="text" class="form-control" id="assetTYPE" name="assetTYPE" required
        value="<?php echo htmlspecialchars($asset['assetTYPE']); ?>">
    </div>

    <div class="mb-3">
      <label for="assetNAME" class="form-label">ชื่อครุภัณฑ์</label>
      <input type="text" class="form-control" id="assetNAME" name="assetNAME" required
        value="<?php echo htmlspecialchars($asset['assetNAME']); ?>">
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="brand" class="form-label">ยี่ห้อ</label>
        <input type="text" class="form-control" id="brand" name="brand" value="<?php echo htmlspecialchars($asset['brand']); ?>">
      </div>
      <div class="col-md-6 mb-3">
        <label for="model" class="form-label">รุ่น</label>
        <input type="text" class="form-control" id="model" name="model" value="<?php echo htmlspecialchars($asset['model']); ?>">
      </div>
    </div>

    <div class="mb-3">
      <label for="Serial_No" class="form-label">Serial No.</label>
      <input type="text" class="form-control" id="Serial_No" name="Serial_No" value="<?php echo htmlspecialchars($asset['Serial_No']); ?>">
    </div>

    <div class="mb-3">
      <label for="date" class="form-label">วันที่ได้รับ</label>
      <input type="date" class="form-control" id="date" name="date" value="<?php echo htmlspecialchars($asset['date']); ?>">
    </div>

    <div class="mb-3">
      <label for="source" class="form-label">แหล่งที่มา</label>
      <input type="text" class="form-control" id="source" name="source" value="<?php echo htmlspecialchars($asset['source']); ?>">
    </div>

    <div class="row">
      <div class="col-md-4 mb-3">
        <label for="price" class="form-label">ราคา</label>
        <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($asset['price']); ?>">
      </div>
      <div class="col-md-4 mb-3">
        <label for="year" class="form-label">ปีที่รับ</label>
        <input type="number" class="form-control" id="year" name="year" value="<?php echo htmlspecialchars($asset['year']); ?>">
      </div>
      <div class="col-md-4 mb-3">
        <label for="contract" class="form-label">หมายเลขสัญญา</label>
        <input type="text" class="form-control" id="contract" name="contract" value="<?php echo htmlspecialchars($asset['contract']); ?>">
      </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
      <button type="submit" class="btn btn-primary">บันทึก</button>
      <button type="button" class="btn btn-secondary" onclick="window.location.href='data.html'">ยกเลิก</button>
    </div>
  </form>
</div>

<!-- Bootstrap 5 JS Bundle (Popper + Bootstrap JS) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</body>
</html>
