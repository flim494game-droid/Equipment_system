<?php
include("../databaseconnect.php");
if (!isset($_SESSION['role']) || $_SESSION['role'] == NULL){
    header("Location: ../../pages/loginREGIS/real/login_F.php");
    exit;
}
if ($_SESSION['role'] == 'admin') {
    header("Location: ../../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ระบบครุภัณฑ์คอมพิวเตอร์</title>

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
    <!-- Font Awesome CDN -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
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
      --BGray: #6c757d;
      --grey: #363636ff;
    }


    /* ✅ ฟอนต์ Sarabun */
    * {
      font-family: 'Sarabun', sans-serif !important;
    }

    /* ❗️ยกเว้นฟอนต์ icon */
    .fa, .fas, .far, .fal, .fad, .fab,
    .nav-icon, .icon, [class*="fa-"], i,
    .material-icons, [class*="ion-"] {
      font-family: 'Font Awesome 5 Free' !important;
      font-weight: 900 !important;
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
    <a href="../index_user.php" class="brand-link">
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
          <a href="../index_user.php" class="d-block">
            <?php echo htmlspecialchars($_SESSION['username']); ?>
          </a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href=".././index_user.php" class="nav-link">
            <i class="fas fa-home nav-icon"></i>
              <p>
                หน้าหลัก
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./asset_F.php" class="nav-link">
              <i class="fas fa-computer nav-icon"></i>
              <p>
                ครุภัณฑ์ในแผนก
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./tracking_system_F.php" class="nav-link active">
              <i class="nav-icon far fa-wrench"></i>
              <p>
                ระบบติดตามงานซ่อม
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./repair_F.php" class="nav-link">
              <i class="nav-icon far fa-bullhorn"></i>
              <p>
                ระบบแจ้งซ่อม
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
            <h1>ระบบติดตามงานซ่อม</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">ระบบติดตามงานซ่อม</li>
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
                <h3 class="card-title">รายละเอียดงานซ่อม</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-striped table-bordered">
                  <!-- header table -->
                  <thead>
                    <tr>
                      <th>วันที่ส่งคำขอ</th>
                      <th>ประเภทครุภัณฑ์</th>
                      <th>ที่ตั้ง</th>
                      <th>ปัญหาการใช้งาน</th>
                      <th>สถานะการซ่อม</th>
                      <th>จัดการ</th>
                    </tr>
                  </thead>
                </table>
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
    <!-- Modal แก้ไข -->
    <div class="modal fade" id="editModal" tabindex="-1">
      <div class="modal-dialog">
        <form id="editForm" class="modal-content border-0 shadow-lg">
          <div class="modal-header" style="background-color: var(--BGray);">
            <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-2"></i>แก้ไขข้อมูลการแจ้งซ่อม</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="request_id" id="editRequestID">

            <div class="form-group">
              <label for="assetSelect"><i class="fas fa-desktop mr-1"></i> ประเภทครุภัณฑ์</label>
              <select name="type" required id="assetSelect" class="form-control">
                <option value="computer">คอมพิวเตอร์</option>
                <option value="printer">เครื่องปริ้น</option>
                <option value="scanner">เครื่องสแกน</option>
                <option value="UPS">เครื่องสำรองไฟ</option>
                <option value="internet">อินเตอร์เน็ต</option>
              </select>
            </div>

            <div class="form-group">
              <label for="editLocation"><i class="fas fa-map-marker-alt mr-1"></i> ที่ตั้ง</label>
              <input type="text" class="form-control" name="location" id="editLocation" required>
            </div>

            <div class="form-group">
              <label for="editProblem"><i class="fas fa-tools mr-1"></i> ปัญหาการใช้งาน</label>
              <input type="text" class="form-control" name="problem" id="editProblem" required>
            </div>
          </div>
          <div class="modal-footer" >
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save mr-1"></i> บันทึก
            </button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">
              <i class="fas fa-times mr-1"></i> ยกเลิก
            </button>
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

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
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
<script>
  $(function () {
    const table = $("#example1").DataTable({
      processing: true,
      serverSide: true,
      ajax: "tracking_system.php",
      order: [[0, 'desc']], 
      columns: [
        { data: "date" },
        { data: "type" },
        { data: "location" },
        { data: "problem" },
        { 
          data: "status", 
          render: function (data, type, row) {
            if (data === 'notDone') {
              return 'รอดำเนินการ';
            } else {
              return 'เสร็จแล้ว';
            }
          } 
        },
        {
          data: "request_id",
          render: function (data, type, row) {
            if (row.status === 'notDone') {
              return `
                <button class="btn btn-warning btn-sm edit-btn" data-id="${data}">แก้ไข</button>
                <button class="btn btn-danger btn-sm delete-btn" data-id="${data}">ลบ</button>
              `;
            } else {
              return `<span class="text-muted">-</span>`;
            }
          },
          

          orderable: false,
          searchable: false
        }
      ],
      responsive: true,
      autoWidth: false,
    });
    // เมื่อคลิกปุ่ม "แก้ไข"
    $('#example1 tbody').on('click', '.edit-btn', function () {
      const row = table.row($(this).closest('tr')).data();

      // ใส่ค่าลงในฟอร์ม
      $('#editRequestID').val(row.request_id);
      $('#assetSelect').val(row.type);
      $('#editLocation').val(row.location);
      $('#editProblem').val(row.problem);

      $('#editModal').modal('show');
    });

    // บันทึกการแก้ไข
    $('#editForm').on('submit', function (e) {
      e.preventDefault();
      $.post('../updateANDdelete/user_update_request.php', $(this).serialize(), function (response) {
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
      $.post('../updateANDdelete/user_delete_request.php', { id }, function (response) {
        console.log(response); // 🕵️ ดูว่า response กลับมาเป็นอะไร
        if (response.status === 'success') {
          $('#deleteModal').modal('hide');
          table.ajax.reload(null, false);
        } else {
          alert('เกิดข้อผิดพลาด: ' + response.message);
        }
      }, 'json');
    });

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

</body>
</html>
