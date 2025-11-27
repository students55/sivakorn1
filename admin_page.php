<?php
session_start();

// 1. ตรวจสอบว่าล็อกอินหรือยัง
if (!isset($_SESSION['user_id'])) {
    header("Location: logi.php");
    exit();
}

// 2. ตรวจสอบว่าเป็น ADMIN หรือไม่
if ($_SESSION['role'] !== 'admin') {
    header("Location: profile.php");
    exit();
}

// ดึงชื่อแอดมินมาเก็บไว้ในตัวแปร
$adminName = isset($_SESSION['fullname']) && !empty($_SESSION['fullname']) 
             ? $_SESSION['fullname'] 
             : $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background-color: #222; color: white; font-family: sans-serif; }
        .admin-container { padding: 50px; text-align: center; }
        .card { background-color: #333; color: white; margin-top: 20px; border: 1px solid #555; transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); border-color: #dc3545; }
        .navbar-brand { font-weight: bold; letter-spacing: 1px; }
    </style>
</head>
<body>
    <!-- Navbar แอดมิน -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-cogs me-2"></i>ADMIN PANEL
            </a>
            
            <div class="d-flex align-items-center">
                <span class="text-white me-3 fw-bold d-none d-md-block">
                    <i class="fas fa-user-shield me-1"></i> 
                    <?php echo htmlspecialchars($adminName); ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i> ออกจากระบบ
                </a>
            </div>
        </div>
    </nav>

    <div class="container admin-container">
        <h1><i class="fas fa-chart-line me-2"></i>ภาพรวมระบบ</h1>
        <p class="text-muted">ยินดีต้อนรับผู้ดูแลระบบ, คุณสามารถจัดการข้อมูลเว็บไซต์ได้ที่นี่</p>
        
        <div class="row justify-content-center mt-5">
            <!-- การ์ด 1: จัดการสมาชิก -->
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x mb-3 text-info"></i>
                        <h4>จัดการสมาชิก</h4>
                        <p class="text-muted small">ดูรายชื่อ, เปลี่ยนสิทธิ์, หรือลบสมาชิกออกจากระบบ</p>
                        
                        <!-- ⭐️ ปุ่มนี้ลิงก์ไปหน้าจัดการสมาชิก ⭐️ -->
                        <a href="admin_manage_users.php" class="btn btn-primary w-100 mt-3">ไปจัดการ</a>
                    </div>
                </div>
            </div>
            
            <!-- การ์ด 2: คลังท่าออกกำลังกาย -->
            <div class="col-md-4">
                <div class="card p-4 h-100">
                     <div class="card-body">
                        <i class="fas fa-dumbbell fa-3x mb-3 text-success"></i>
                        <h4>คลังท่าออกกำลังกาย</h4>
                        <p class="text-muted small">เพิ่ม, ลบ, หรือแก้ไขท่าออกกำลังกายในฐานข้อมูล</p>
                        <button class="btn btn-success w-100 mt-3">ไปจัดการ</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>