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
  <!-- เพิ่ม select2 -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.3.0/dist/select2-bootstrap4.min.css" rel="stylesheet" />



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
      /* แก้ Select2 ไม่ให้ใช้ฟอนต์ผิด หรือฟอนต์ fallback */
    .select2-container--bootstrap4 .select2-selection,
    .select2-container--bootstrap4 .select2-selection__rendered,
    .select2-container--bootstrap4 .select2-results__option {
      font-family: 'Sarabun', sans-serif !important;
      font-weight: 400 !important;  /* ปรับให้ไม่หนาเกินไป */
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
                <a href="../tables/data_F.php" class="nav-link">
                  <i class="fas fa-laptop nav-icon"></i>
                  <p>ตารางทะเบียนครุภัณฑ์</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/maintenance_F.php" class="nav-link active">
                  <i class="fas fa-tools nav-icon"></i>
                  <p>ตรวจสอบและซ่อมบำรุง</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/status_F.php" class="nav-link ">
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
            <h1>การตรวจสอบและซ่อมบำรุง</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">การตรวจสอบและซ่อมบำรุง</li>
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
                  <h3 class="card-title mb-0 mr-2">การตรวจสอบและซ่อมบำรุง</h3>
                  <!-- ปุ่มเพิ่ม -->
                  <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addModal">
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
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>รหัสการซ่อมบำรุง</th>
                      <th>หมายเลขครุภัณฑ์</th>
                      <th>ชื่อครุภัณฑ์</th>
                      <th>วันที่ตรวจสอบ</th>
                      <th>รายการตรวจสอบ</th>
                      <th>สถานะการทำงาน</th>
                      <th>รายการแจ้งซ่อม</th>
                      <th>ผลการตรวจสอบ</th>
                      <th>จัดการ</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Modal แก้ไข -->
    <div class="modal fade" id="editModal" tabindex="-1">
      <div class="modal-dialog">
        <form id="editForm" class="modal-content">
          <div class="modal-header bg-primary">
            <h5 class="modal-title">แก้ไขข้อมูล</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="maintenanceID" id="editMaintenanceID">
            <div class="form-group">
              <label for="assetSelect">ครุภัณฑ์</label><br>
              <select name="assetID" required id="editAssetID" class="form-control select2bs4" style="width: 100%;">
              </select>
            </div>
            <!-- <div class="form-group">
              <label>รหัสครุภัณต์</label>
              <input type="text" class="form-control" name="assetID" id="editAssetID">
            </div> -->
            <div class="form-group">
              <label>วันที่ตรวจสอบ</label>
              <input type="datetime-local" class="form-control" name="mainDATE" id="editMainDATE">
            </div>
            <div class="form-group">
              <label>รายการตรวจสอบ</label>
              <select class="form-control" name="checklist" id="editChecklist">
                <option value="">-- เลือกประเภท --</option>
                <option value="Software">Software</option>
                <option value="Hardware">Hardware</option>
              </select>
            </div>
            <div class="form-group">
              <label>สถานะการทำงาน</label>
              <input type="text" class="form-control" name="situation" id="editSituation">
            </div>
            <div class="form-group">
              <label>รายการแจ้งซ่อม</label>
              <input type="text" class="form-control" name="maintenanceLIST" id="editMaintenancelist">
            </div>
            <div class="form-group">
              <label>ผลการตรวจสอบ</label>
              <input type="text" class="form-control" name="result" id="editResult">
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">บันทึก</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">ยกเลิก</button>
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
            <input type="hidden" id="deleteMaintenanceID">
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-outline-light" data-dismiss="modal">ยกเลิก</button>
            <button type="button" class="btn btn-outline-light" id="confirmDeleteBtn">ลบ</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal เพิ่มข้อมูล -->
    <div class="modal fade" id="addModal" tabindex="-1">
      <div class="modal-dialog">
        <form id="addForm" class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">เพิ่มข้อมูลการซ่อมบำรุง</h5>
            <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="assetSelect">ครุภัณฑ์</label><br>
              <select name="assetID" required id="assetSelect" class="form-control select2bs4" style="width: 100%;">
              </select>
            </div>
            <div class="form-group">
              <label>วันที่ตรวจสอบ</label>
              <input type="datetime-local" class="form-control" name="mainDATE" required>
            </div>
            <div class="form-group">
              <label>รายการตรวจสอบ</label>
              <select name="checklist" class="form-control" required>
                <option value="">-- เลือกประเภท --</option>
                <option value="Software">Software</option>
                <option value="Hardware">Hardware</option>
              </select>
            </div>
            <div class="form-group">
              <label>สถานะการทำงาน</label>
              <textarea class="form-control" name="situation" rows="2"></textarea>
            </div>
            <div class="form-group">
              <label>รายการแจ้งซ่อม</label>
              <textarea class="form-control" name="maintenanceLIST" rows="2"></textarea>
            </div>
            <div class="form-group">
              <label>ผลการตรวจสอบ</label>
              <textarea class="form-control" name="result" rows="2"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">บันทึก</button>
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

<!-- Script -->
<script>
  let table;

  $(function () {
    table = $("#example1").DataTable({
      processing: true,
      serverSide: true,
      responsive: true,
      autoWidth: false, 
      ajax: "maintenance.php",
      order: [[0, 'asc']], 
      columns: [
        { data: "maintenanceID" },
        { data: "assetNUM" },
        { data: "assetNAME" },
        { data: "mainDATE" },
        { data: "checklist" },
        { data: "situation" },
        { data: "maintenanceLIST" },
        { data: "result" },
        
        {
          data: "maintenanceID",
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

    // Initialize Select2 for Add Modal
    // เพิ่ม
    $('#assetSelect').select2({ // เพิ่ม #addStatusSelect
      theme: 'bootstrap4',
      dropdownParent: $('#addModal')
    });

    $('#editAssetID').select2({
      theme: 'bootstrap4',
      dropdownParent: $('#editModal')
    });


    // เมื่อคลิกปุ่ม "แก้ไข"
    $('#example1 tbody').on('click', '.edit-btn', function () {
      const row = table.row($(this).closest('tr')).data();
      console.log(row);
      // ใส่ค่าลงในฟอร์ม
      $('#editMaintenanceID').val(row.maintenanceID);
      $('#editMainDATE').val(row.mainDATE);
      $('#editChecklist').val(row.checklist);
      $('#editSituation').val(row.situation);
      $('#editMaintenancelist').val(row.maintenanceLIST);
      $('#editResult').val(row.result);

      // เปิด modal ก่อน แล้วค่อยใส่ค่า Select2
      $('#editModal').modal('show');

      // Delay เล็กน้อยเพื่อให้ dropdown มีเวลา render
      setTimeout(function () {
        $('#editAssetID').val(row.assetID).trigger('change');
      }, 300);
    });




    // บันทึกการแก้ไข
    $('#editForm').on('submit', function (e) {
      e.preventDefault();
      $.post('update/update_maintenance.php', $(this).serialize(), function (response) {
        if (response.status === 'success') {
          $('#editModal').modal('hide');
        $('#example1').DataTable().ajax.reload(null, false);
        } else {
          alert('เกิดข้อผิดพลาด: ' + response.message);
        }
      }, 'json');
    });

    // เปิด Modal ลบ
    $('#example1 tbody').on('click', '.delete-btn', function () {
      const id = $(this).data('id');
      $('#deleteMaintenanceID').val(id);
      $('#deleteModal').modal('show');
    });

    // ยืนยันการลบ
    $('#confirmDeleteBtn').on('click', function () {
      const id = $('#deleteMaintenanceID').val();
      $.post('delete/delete_maintenance.php', { id }, function (response) {
        if (response.status === 'success') {
          $('#deleteModal').modal('hide');
          table.ajax.reload(null, false);
        } else {
          alert('เกิดข้อผิดพลาด: ' + response.message);
        }
      }, 'json');
    });
  });

  $('#addForm').on('submit', function (e) {
    e.preventDefault();
    $.post('insert/insert_maintenance.php', $(this).serialize(), function (response) {
      if (response.status === 'success') {
        $('#addModal').modal('hide');
        $('#addForm')[0].reset();
        table.ajax.reload(null, false);
        // Reset Select2 after form submission
        $('#assetSelect').val('').trigger('change');  
      } else {
        alert('เกิดข้อผิดพลาด: ' + response.message);
      }
    }, 'json');
  });
  // โหลดข้อมูลสำหรับ Select2 ใน Modal เพิ่มข้อมูล
  // drop-down ครุภัณฑ์
  $.getJSON('get/get_asset.php', function (response) {
    if (response.status === 'success') {
      let options = '<option value="">-- เลือกครุภัณฑ์ --</option>';
      $.each(response.data, function (i, asse) {
        options += `<option value="${asse.assetID}">${asse.assetNAME}</option>`;
      });
      $('#assetSelect').html(options);
      $('#editAssetID').html(options);
    } else {
      alert('เกิดข้อผิดพลาดในการโหลดข้อมูลครุภัณฑ์');
    }
  });


  function exportExcel() {
    window.location.href = "export/export_excel_maintenance.php";
  }

  function exportPDF() {
    window.location.href = "export/export_pdf_maintenance.php";
  }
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

</body>
</html>
