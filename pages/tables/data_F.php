<?php
include("connectdatabase.php");
if (!isset($_SESSION['role']) || $_SESSION['role'] == NULL){
    header("Location: ../../pages/loginREGIS/real/login_F.php");
    exit;
}
if ($_SESSION['role'] == 'user') {
    header("Location: ../../user/index_user.php");
    exit;
}

// ดึงประเภทครุภัณฑ์
$typeRes = $conn->query("SELECT DISTINCT assetTYPE FROM asset_register ORDER BY assetTYPE")->fetchAll(PDO::FETCH_COLUMN);
// ดึงแผนก/username
$brandRes = $conn->query("SELECT DISTINCT brand FROM asset_register WHERE is_active = 1 ORDER BY brand")->fetchAll(PDO::FETCH_COLUMN);
// ดึงปีงบประมาณแบบไม่ซ้ำ
$yearRes = $conn->query("SELECT DISTINCT year FROM asset_register WHERE is_active = 1 ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ระบบครุภัณฑ์คอมพิวเตอร์</title>

  <!-- jQuery -->
  <script src="../../plugins/jquery/jquery.min.js"></script>
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">

  <style>
    /* ✅ ใช้ Sarabun กับทุกองค์ประกอบ (ทั่วไป) */
    * {
      font-family: 'Sarabun', sans-serif !important;
    }

    body, html,
    h1, h2, h3, h4, h5, h6,
    p, span, a, li, ul, ol, div, section, article, aside, header, footer,
    label, input, select, textarea, button,
    table, th, td, thead, tbody, tfoot,
    .nav, .nav-link, .navbar, .main-sidebar, .content-wrapper,
    .dropdown-menu, .dropdown-item, .breadcrumb,
    .card, .card-title, .card-body, .card-header,
    .modal, .modal-title, .modal-body, .modal-footer,
    .btn, .form-control, .form-group, .alert, .badge,
    .pagination, .page-link, .toast, .tooltip,
    .dataTables_wrapper, .dataTable,
    .select2-container, .select2-selection, .select2-results {
      font-family: 'Sarabun', sans-serif !important;
    }

    /* ❗️ยกเว้นไม่ใช้ Sarabun กับพวกไอคอน */
    .fa, .fas, .far, .fal, .fad, .fab,
    .nav-icon, .icon, [class*="fa-"], i,
    .material-icons, [class*="ion-"] {
      font-family: 'Font Awesome 5 Free' !important;
      font-weight: 900 !important;
    }

    :root {
      --dark-moss-green: #606c38ff;
      --dark-moss-green2: #4d572dff;
      --pakistan-green: #283618ff;
      --cornsilk: #fefae0ff;
      --earth-yellow: #dda15eff;
      --tigers-eye: #bc6c25ff;
      --tea-green: #ccd5aeff;
      --beige: #e9edc9ff;
      --papaya-whip: #faedcdff;
      --buff: #d4a373ff;
      --timberwolf: #dad7cdff;
      --sage: #a3b18aff;
      --fern-green: #588157ff;
      --hunter-green: #3a5a40ff;
      --brunswick-green: #344e41ff;
      --grey: #363636ff;
    }

    /* Navbar */
    .main-header.navbar {
      background-color: var(--grey);
      color: var(--pakistan-green);
    }
    .main-header.navbar a.nav-link, 
    .main-header.navbar .navbar-nav .nav-link {
      color: var(--cornsilk);
    }
    .main-header.navbar a.nav-link:hover {
      color: var(--buff);
    }

    /* Sidebar */
    .main-sidebar {
      background-color: var(--dark-moss-green);
      color: var(--cornsilk);
    }
    .main-sidebar .brand-link {
      background-color: var(--dark-moss-green);
      color: var(--cornsilk);
    }
    .main-sidebar .brand-link:hover {
      background-color: var(--dark-moss-green2);
      color: var(--pakistan-green);
    }
    .main-sidebar .nav-sidebar > .nav-item > .nav-link {
      color: var(--cornsilk);
    }
    .main-sidebar .nav-sidebar > .nav-item > .nav-link.active {
      background-color: var(--earth-yellow);
      color: var(--cornsilk);
      font-weight: 600;
    }
    .main-sidebar .nav-sidebar > .nav-item > .nav-link:hover {
      background-color: var(--dark-moss-green2);
      color: var(--cornsilk);
    }

    /* Footer */
    .main-footer {
      background-color: var(--grey);
      color: var(--cornsilk);      font-weight: 500;
    }
  
  </style>

</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
   <!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i>
      </a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <li class="nav-item">
      <a href="#" id="logoutBtn" class="nav-link">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </li>
  </ul>
</nav>
  <!-- /.navbar -->

<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="../../index.php" class="brand-link">
      <img src="../../dist/img/NMH.png" alt="NMH Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">ระบบครุภัณฑ์</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../../dist/img/usericon.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Admin</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
             with font-awesome or any other icon font library -->
           <li class="nav-item">
            <a href="../../index.php" class="nav-link">
             <i class="fas fa-home nav-icon"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>

          <li class="nav-header">Tables</li>
          
              <li class="nav-item">
                <a href="../tables/data_F.php" class="nav-link active">
                  <i class="fas fa-laptop nav-icon"></i>
                  <p>ตารางทะเบียนครุภัณฑ์</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/maintenance_F.php" class="nav-link">
                  <i class="fas fa-tools nav-icon"></i>
                  <p>ตรวจสอบและซ่อมบำรุง</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/status_F.php" class="nav-link">
                  <i class="fas fa-circle nav-icon"></i>
                  <p>สถานะการใช้งาน</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/request_F.php" class="nav-link ">
                  <i class="fas fa-clipboard-list nav-icon"></i>
                  <p>คำร้องขอ</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/employee_F.php" class="nav-link ">
                  <i class="far fa-solid fa-users nav-icon"></i>
                  <p>พนักงาน</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/user_F.php" class="nav-link ">
                  <i class="far fa-solid fa-user nav-icon"></i>
                  <p>ผู้ใช้งาน</p>
                </a>
              </li>

          <li class="nav-header">รายงาน</li>
          
              <li class="nav-item">
                <a href="../../report/table/assetPrice_F.php" class="nav-link">
                   <i class="fas fa-dollar-sign nav-icon"></i>
                  <p>ราคารวมครุภัณฑ์</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../report/table/REasset_F.php" class="nav-link">
                  <i class="fas fa-file-alt nav-icon"></i>
                  <p>รายงานครุภัณฑ์</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../report/table/REstatus_F.php" class="nav-link">
                   <i class="fas fa-info-circle nav-icon"></i>
                  <p>สถานะการใช้งาน</p>
                </a>
              </li>

          <li class="nav-header">การบันทึก</li>
          <li class="nav-item">
            <a href="../tables/loginlogout_log_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                บันทึกการเข้า-ออกระบบ
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../tables/activityLOG_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                บันทึกกิจกรรม
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../tables/Transfer_History_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                ประวัติการโอนย้าย
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../tables/export_LOG_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                กิจกรรมบันทึกไฟล์
              </p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>ตารางทะเบียนครุภัณฑ์</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">ตารางทะเบียนครุภัณฑ์</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
             <div class="card-header">
              <div class="d-flex align-items-center justify-content-between w-100 flex-wrap">
                <div class="d-flex align-items-center">
                  <h3 class="card-title mb-0 mr-2">ตารางทะเบียนครุภัณฑ์</h3>
                  <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addAssetModal">
                    <i class="fas fa-plus"></i> เพิ่มข้อมูล
                  </button>
                </div>
                <div class="mt-2 mt-md-0 ml-auto">
                  <button onclick="exportExcel()" class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel"></i> ส่งออก Excel
                  </button>
                  <button onclick="exportPDF()" class="btn btn-danger btn-sm ml-2">
                    <i class="fas fa-file-pdf"></i> ส่งออก PDF
                  </button>
                </div>
              </div>
            </div>
              <!-- /.card-header -->
              <div class="card-body">
              <div style="overflow-x:auto;">
                <table id="example1" class="table table-striped table-bordered">
                  <!-- header table -->
                  <thead>
                    <tr>  
                      <th>หมายเลขครุภัณฑ์</th>
                      <th>ประเภทครุภัณฑ์</th>
                      <th>ชื่อครุภัณฑ์</th>
                      <th>ยี่ห้อ</th>
                      <th>รุ่น</th>
                      <th>Serial_No</th>
                      <th>วันที่ได้รับ</th>
                      <th>แหล่งที่มา</th>
                      <th>ราคา</th>
                      <th>ปีงบประมาณ</th>
                      <th>หมายเลขสัญญา</th>
                      <th>จัดการ</th>
                    </tr>
                  </thead>
                </table>
              </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->

    <!-- Modal แก้ไขข้อมูล -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <form id="editForm" enctype="multipart/form-data">
          <div class="modal-content">
            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title" id="editModalLabel">แก้ไขข้อมูลครุภัณฑ์</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <!-- input fields -->
              <input type="hidden" name="assetID" id="editAssetID">
              <input type="hidden" name="oldContractBase64" id="oldContractBase64">

              <div class="form-group">
                <label>เลขครุภัณฑ์</label>
                <input type="text" class="form-control" name="assetNUM" id="editAssetNUM" required>
              </div>

              <div class="form-group">
                <label>ประเภท</label>
                <select class="form-control" name="assetTYPE" id="editAssetTYPE" required>
                  <option value="">-- เลือกประเภท --</option>
                  <option value="computer">computer</option>
                  <option value="printer">printer</option>
                  <option value="scanner">scanner</option>
                  <option value="UPS">UPS</option>
                  <option value="internet">internet</option>
                </select>
              </div>

              <div class="form-group">
                <label>ชื่อครุภัณฑ์</label>
                <input type="text" class="form-control" name="assetNAME" id="editAssetNAME" required>
              </div>

              <div class="form-group">
                <label>ยี่ห้อ</label>
                <input type="text" class="form-control" name="brand" id="editBrand">
              </div>

              <div class="form-group">
                <label>รุ่น</label>
                <input type="text" class="form-control" name="model" id="editModel">
              </div>

              <div class="form-group">
                <label>Serial Number</label>
                <input type="text" class="form-control" name="Serial_No" id="editSerialNo">
              </div>

              <div class="form-group">
                <label>วันที่ได้รับ</label>
                <input type="datetime-local" class="form-control" name="date" id="editDate">
              </div>

              <div class="form-group">
                <label>แหล่งที่มา</label>
                <input type="text" class="form-control" name="source" id="editSource">
              </div>

              <div class="form-group">
                <label>ราคา</label>
                <input type="number" class="form-control" name="price" id="editPrice">
              </div>

              <div class="form-group">
                <label>ปีงบประมาณ</label>
                <input type="text" class="form-control" name="year" id="editYear">
              </div>

              <div class="form-group">
                <label>ไฟล์สัญญา (แนบใหม่หากต้องการอัปเดต)</label>
                <input type="file" class="form-control" name="contractFile" id="editContract" accept="application/pdf">
              </div>
            </div>

            <div class="modal-footer">
              <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">ยกเลิก</button>
            </div>
          </div>
        </form>
      </div>
    </div>



    <!-- Modal ลบ -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
      <div class="modal-dialog modal-sm">
        <div class="modal-content bg-danger">
          <div class="modal-header">
            <h4 class="modal-title">ยืนยันการลบ</h4>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <p>คุณแน่ใจว่าต้องการลบข้อมูลนี้หรือไม่?</p>
            <input type="hidden" id="deleteID">
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-outline-light" data-dismiss="modal">ยกเลิก</button>
            <button type="button" class="btn btn-outline-light" id="confirmDeleteBtn">ลบ</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal เพิ่มครุภัณฑ์ -->
    <div class="modal fade" id="addAssetModal" tabindex="-1">
      <div class="modal-dialog">
        <form id="addAssetForm" class="modal-content" enctype="multipart/form-data" method="POST">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">เพิ่มข้อมูลครุภัณฑ์</h5>
            <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">

            <div class="form-group">
              <label>หมายเลขครุภัณฑ์ (assetNUM)</label>
              <input type="text" class="form-control" name="assetNUM" required maxlength="50">
            </div>

            <div class="form-group">
              <label>ประเภทครุภัณฑ์ (assetTYPE)</label>
              <select name="assetTYPE" class="form-control">
                <option value="computer">คอมพิวเตอร์</option>
                <option value="printer">เครื่องปริ้น</option>
                <option value="scanner">เครื่องสแกน</option>
                <option value="UPS">เครื่องสำรองไฟ</option>
                <option value="internet">อินเตอร์เน็ต</option>
              </select>
            </div>

            <div class="form-group">
              <label>ชื่อครุภัณฑ์ (assetNAME)</label>
              <input type="text" class="form-control" name="assetNAME" required maxlength="50">
            </div>

            <div class="form-group">
              <label>ยี่ห้อ (brand)</label>
              <input type="text" class="form-control" name="brand" maxlength="50">
            </div>

            <div class="form-group">
              <label>รุ่น (model)</label>
              <input type="text" class="form-control" name="model" maxlength="50">
            </div>

            <div class="form-group">
              <label>Serial Number</label>
              <input type="text" class="form-control" name="Serial_No" maxlength="50">
            </div>

            <div class="form-group">
              <label>วันที่ได้รับ</label>
              <input type="datetime-local" class="form-control" name="date">
            </div>

            <div class="form-group">
              <label>แหล่งที่มา (source)</label>
              <input type="text" class="form-control" name="source" maxlength="100">
            </div>

            <div class="form-group">
              <label>ราคา (บาท)</label>
              <input type="number" class="form-control" name="price" step="0.01" min="0">
            </div>

            <div class="form-group">
              <label>ปีงบประมาณ (year)</label>
              <input type="text" class="form-control" name="year" maxlength="50">
            </div>

            <div class="form-group">
              <label>แนบไฟล์สัญญา (contract)</label>
              <input type="file" class="form-control" name="contractFile" accept=".pdf,.doc,.docx,.jpg,.png">
            </div>

          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">บันทึก</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">ยกเลิก</button>
          </div>
        </form>
      </div>
    </div>


  </div>
  <!-- /.content-wrapper -->
   <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      ระบบครุภัณฑ์
    </div>
    โรงพยาบาลเทศบาลนครนครศรีธรรมราช
  </footer>
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->


<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../../plugins/jszip/jszip.min.js"></script>
<script src="../../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- เพิ่มwselect2  -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Page specific script -->
<script>
  let table;

  $(function () {
    table = $("#example1").DataTable({
      serverSide: true,
      processing: true,
      responsive: true,
      autoWidth: false, 
      ajax: {    
        url: "data.php",

        type: "GET",
        data: function (d) {
          d.assetTYPE = $('#filterType').val();
          d.brand = $('#filterBrand').val();
          d.year = $('#filterYear').val();
        }
      },
      order: [[7, 'asc']], 
      columns: [
        { data: "assetNUM" },
        { data: "assetTYPE" },
        { data: "assetNAME" },
        { data: "brand" },
        { data: "model" },
        { data: "Serial_No" },
        { data: "date" },
        { data: "source" },
        { data: "price" },
        { data: "year" },

        // ✅ คอลัมน์ดูไฟล์แนบ
        {
          data: "contract",
          render: function (data, type, row) {
            if (!data) return '-';
            const mimeType = "application/pdf"; // เปลี่ยนตามชนิดไฟล์จริง
            return `
              <button class="btn btn-sm btn-info view-contract" 
                      data-base64="${data}" 
                      data-mime="${mimeType}">
                ดูไฟล์
              </button>`;
          }
        },

        // ✅ คอลัมน์จัดการ (แก้ไข/ลบ)
        {
          data: "assetID",
          render: function (data, type, row) {
            return `
              <button class="btn btn-warning btn-sm edit-btn" data-id="${data}">แก้ไข</button>
              <button class="btn btn-danger btn-sm delete-btn" data-id="${data}">ลบ</button>
            `;
          },
          orderable: false,
          searchable: false
        }
      ]
    });

    // ✅ คลิกปุ่ม "ดูไฟล์" → เปิด base64 เป็นไฟล์
    $(document).on('click', '.view-contract', function () {
      let base64 = $(this).data('base64');
      if (!base64) return alert('ไม่มีไฟล์แนบ');

      // ลบช่องว่าง, newline, carriage return
      base64 = base64.replace(/(\r\n|\n|\r|\s)/gm, '');

      try {
        const blob = base64ToBlob(base64, $(this).data('mime'));
        const url = URL.createObjectURL(blob);
        window.open(url, '_blank');
      } catch (error) {
        alert('ไฟล์แนบไม่ถูกต้อง เปิดไม่ได้');
        console.error(error);
      }
    });


    function base64ToBlob(base64, mime) {
      // แปลง base64 เป็น binary string
      const byteCharacters = atob(base64);
      const byteArrays = [];

      for (let offset = 0; offset < byteCharacters.length; offset += 512) {
        const slice = byteCharacters.slice(offset, offset + 512);
        const byteNumbers = new Array(slice.length);
        for (let i = 0; i < slice.length; i++) {
          byteNumbers[i] = slice.charCodeAt(i);
        }
        byteArrays.push(new Uint8Array(byteNumbers));
      }
      return new Blob(byteArrays, { type: mime });
    }


    // ✅ คลิกปุ่ม "แก้ไข"
    $('#example1 tbody').on('click', '.edit-btn', function () {
      const row = table.row($(this).closest('tr')).data();

      $('#editAssetID').val(row.assetID);
      $('#editAssetNUM').val(row.assetNUM);
      $('#editAssetTYPE').val(row.assetTYPE);
      $('#editAssetNAME').val(row.assetNAME);
      $('#editBrand').val(row.brand);
      $('#editModel').val(row.model);
      $('#editSerialNo').val(row.Serial_No);
      $('#editDate').val(row.date ? row.date.replace(' ', 'T') : '');
      $('#editSource').val(row.source);
      $('#editPrice').val(row.price);
      $('#editYear').val(row.year);

      // ✅ เก็บค่า base64 เดิมเพื่อใช้ส่งกลับ
      $('#oldContractBase64').val(row.contract || '');

      // ❌ ไม่แสดง base64 ให้ผู้ใช้ดู
      $('#editContract').val('');

      $('#editModal').modal('show');
    });


    // ✅ ส่งข้อมูลแก้ไข
    $('#editForm').on('submit', function (e) {
      e.preventDefault();

      const formData = new FormData(this);

      $.ajax({
        url: 'update/update_asset.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (response) {
          if (response.status === 'success') {
            $('#editModal').modal('hide');
            table.ajax.reload(null, false);
          } else {
            alert('เกิดข้อผิดพลาด: ' + response.message);
          }
        },
        error: function () {
          alert('เกิดข้อผิดพลาดขณะส่งข้อมูล');
        }
      });
    });


    // ✅ คลิก "ลบ"
    $('#example1 tbody').on('click', '.delete-btn', function () {
      const id = $(this).data('id');
      $('#deleteID').val(id);
      $('#deleteModal').modal('show');
    });

    // ✅ ยืนยันลบ
    $('#confirmDeleteBtn').on('click', function () {
      const id = $('#deleteID').val();
      $.post('delete/delete_asset.php', { id }, function (response) {
        if (response.status === 'success') {
          $('#deleteModal').modal('hide');
          table.ajax.reload(null, false);
        } else {
          alert('เกิดข้อผิดพลาด: ' + response.message);
        }
      }, 'json');
    });

    // ✅ เพิ่มข้อมูลใหม่
    $('#addAssetForm').on('submit', function (e) {
      e.preventDefault();

      const formData = new FormData(this);

      $.ajax({
        url: 'insert/insert_asset.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (response) {
          if (response.status === 'success') {
            $('#addAssetModal').modal('hide');
            $('#addAssetForm')[0].reset();
            table.ajax.reload(null, false);
          } else {
            alert('เกิดข้อผิดพลาด: ' + response.message);
          }
        },
        error: function () {
          alert('เกิดข้อผิดพลาดขณะส่งข้อมูล');
        }
      });
    });

    // ✅ ส่งออก
    window.exportExcel = function () {
      const params = new URLSearchParams({
        filterType: $('#filterType').val(),
        filterBrand: $('#filterBrand').val(),
        filterYear: $('#filterYear').val()
      });
      window.location.href = "export/export_excel_asset.php?" + params.toString();
    };


    window.exportPDF = function () {
      const params = new URLSearchParams({
        filterType: $('#filterType').val(),
        filterBrand: $('#filterBrand').val(),
        filterYear: $('#filterYear').val()
      });
      window.location.href = "export/export_pdf_asset.php?" + params.toString();
    };


    // ✅ นำ filter ที่ซ่อนไว้มาวางหลัง "Show entries"
    $('#example1_length').append($('#filters').html());

    // ✅ เมื่อ filter เปลี่ยน ให้ reload ตาราง
    $('#filterYear, #filterType, #filterBrand').on('change', function () {
      table.draw();
    });

    table.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
  document.getElementById("logoutBtn").addEventListener("click", function (e) {
    e.preventDefault();
    Swal.fire({
      title: "คุณแน่ใจหรือไม่?",
      text: "คุณจะออกจากระบบ",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "ใช่, ออกจากระบบ",
      cancelButtonText: "ยกเลิก"
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = "../../pages/loginREGIS/real/logout.php";
      }
    });
  });
</script>
  <!-- ✅ ตำแหน่งนี้แนะนำใส่ไว้ก่อนปิด </body> -->
  <div id="filters" style="display:none;">

    <label style="margin-left:8px;">
      ประเภท:
      <select id="filterType" class="form-control form-control-sm">
        <option value="">-- ประเภทครุภัณฑ์ --</option>
        <?php foreach($typeRes as $ty): ?>
          <option value="<?= htmlspecialchars($ty) ?>"><?= htmlspecialchars($ty) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label style="margin-left:8px;">
      ยี่ห้อ:
      <select id="filterBrand" class="form-control form-control-sm">
        <option value="">-- ยี่ห้อ --</option>
        <?php foreach($brandRes as $us): ?>
          <option value="<?= htmlspecialchars($us) ?>"><?= htmlspecialchars($us) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label style="margin-left:8px;">
      ปี:
      <select id="filterYear" class="form-control form-control-sm">
        <option value="">-- ปีงบประมาณ --</option>
        <?php foreach($yearRes as $yr): ?>
          <option value="<?= htmlspecialchars($yr) ?>"><?= htmlspecialchars($yr) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    
  </div>
</body>
</html>
