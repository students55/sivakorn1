<?php
session_start(); // ⭐️ ต้องอยู่บรรทัดที่ 1 เสมอ

// 1. ตรวจสอบสิทธิ์ (ยามเฝ้าหน้า)
// ⭐️ เช็ค Session จาก "logi.php" (เราใช้ 'user_id' เป็นหลัก)
if (!isset($_SESSION['user_id'])) { 
    // ถ้ายังไม่ได้ล็อกอิน (ไม่มี session 'user_id')
    echo "กรุณาล็อกอินก่อนครับ";
    echo "<br><a href='logi.php'>ไปหน้าล็อกอิน</a>"; // ⭐️ กลับไปที่ logi.php
    exit();
}

// 2. ถ้าล็อกอินแล้ว ดึงชื่อมาโชว์
// (เช็คเผื่อ user เก่าที่ยังไม่มี fullname)
$fullname = isset($_SESSION['fullname']) && !empty($_SESSION['fullname']) 
            ? htmlspecialchars($_SESSION['fullname']) 
            : htmlspecialchars($_SESSION['username']);

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์ของฉัน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #1a66c9ff;
            --dark-color: #1a1a1a;
            --light-color: #1f1f1f;
            --box-bg: #2a2a2a;
            --text-color: #e0e0e0;
        }
        body { 
            font-family: 'Roboto', sans-serif; 
            background: var(--light-color); 
            color: var(--text-color);
            padding-top: 70px; /* กัน Navbar ทับ */
        }
        .navbar {
            background-color: var(--dark-color) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }
        .navbar-brand {
            font-family: 'Oswald', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color) !important;
            display: flex;
            align-items: center;
        }
        .navbar-logo {
            height: 45px;
            width: auto;
            margin-right: 10px;
        }
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.7) !important;
            font-weight: 700;
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
        }
        .navbar-text {
             color: rgba(255, 255, 255, 0.9) !important;
             font-weight: 700;
             margin-right: 15px;
        }
        
        .profile-card {
            max-width: 700px;
            margin: 50px auto;
            padding: 30px;
            background-color: var(--box-bg);
            border-radius: 10px;
            border: 1px solid var(--primary-color);
        }
        .profile-card h1 {
             color: var(--primary-color);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="mainpage.php">
                 <img src="image/logo.png.jpg" alt="FitLife Logo" class="navbar-logo">
                FITLIFE
            </a>
            
            <div class="d-flex">
                <ul class="navbar-nav ms-auto flex-row">
                    <li class="nav-item">
                        <span class="navbar-text">
                            <i class="fas fa-user me-1"></i>
                            <?php echo $fullname; ?>
                        </span> 
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="nav-link">
                            <i class="fas fa-sign-out-alt me-1"></i>ออกจากระบบ
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="profile-card">
        <h1 class="text-center">สวัสดีคุณ, <?php echo $fullname; ?></h1>
        <hr>
        <p>นี่คือหน้าโปรไฟล์ส่วนตัวของคุณ</p>
        <p>ยินดีต้อนรับสู่ FitLife!</p>
        <a href="mainpage.php" class="btn btn-primary mt-3">กลับไปหน้าหลัก</a>
        <a href="fitness_tools.php" class="btn btn-secondary mt-3">ไปหน้าเครื่องมือ</a>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>