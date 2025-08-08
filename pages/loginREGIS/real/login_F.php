<!DOCTYPE html>
<html lang="th">
<head>

    <meta charset="UTF-8">
    <title>Login Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">


    <style>
        :root{
            --dark-moss-green3: #353d1aff;

        }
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
        
    </style>
</head>
<body>
<div class="container login-container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="login-card">
                <div class="text-center">
                    <img src="../../../dist/img/NMH.png" class="img-circle elevation-2" alt="Logo Image" style="width: 200px; height: 200px;">
                </div>
                <form id="loginForm">   
                    <div class="mb-3">
                        <label for="username" class="form-label">ชื่อผู้ใช้</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">รหัสผ่าน</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-secondary w-100">เข้าสู่ระบบ</button>
                </form>
                <div id="message" class="mt-3 text-center"></div>
            </div>
        </div>
    </div>
</div>

<script>
$(function(){
    $('#loginForm').on('submit', function(e){
        e.preventDefault();

        Swal.fire({
            title: 'กำลังตรวจสอบ...',
            didOpen: () => {
                Swal.showLoading();
            },
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false
        });

        $.ajax({
            url: 'login.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res){
                Swal.close(); // ปิด loading
                
                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'เข้าสู่ระบบสำเร็จ',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = res.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: res.message
                    });
                }
            },
            error: function() {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'ข้อผิดพลาด!',
                    text: 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้'
                });
            }
        });
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
