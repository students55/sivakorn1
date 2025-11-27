<?php
session_start();

// ⭐️ 1. ตรวจสอบว่าล็อกอินหรือยัง
// ถ้ายังไม่ล็อกอิน ให้เด้งกลับไปหน้า login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "fitlife_db";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ⭐️ 2. ส่วน Logic PHP (จะมาทำทีหลัง) ⭐️
$workout_plan_html = ""; // สร้างตัวแปรว่างไว้ก่อน
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ดึงค่าจากฟอร์ม
    $goal = $_POST['goal'];
    $experience = $_POST['experience'];
    $frequency = (int)$_POST['frequency'];
    $equipment = $_POST['equipment'];

    //
    // === (พื้นที่ว่าง) ===
    // นี่คือส่วนที่ "ซับซ้อน" ที่สุด ที่เราจะเขียน Logic
    // เพื่อ SELECT ท่าจากตาราง 'exercises'
    // แล้วสร้างเป็นตาราง HTML
    //
    // === (จบพื้นที่ว่าง) ===

    // ⭐️ ข้อมูลตัวอย่าง (ชั่วคราว) ⭐️
    // เพื่อให้เห็นภาพว่าผลลัพธ์จะเป็นยังไง
    $workout_plan_html = "<h3 class='mt-5 text-center'>ตารางฝึกของคุณ (ตัวอย่าง)</h3>";
    $workout_plan_html .= "<p class='text-center'>เป้าหมาย: $goal, ประสบการณ์: $experience, $frequency วัน/สัปดาห์</p>";
    
    $workout_plan_html .= "<h4 class='text-primary mt-4'>วันที่ 1: อก และ ไหล่</h4>";
    $workout_plan_html .= "<ul>";
    $workout_plan_html .= "<li>เบนช์เพรส (บาร์เบล) (3 เซ็ต x 10 ครั้ง)</li>";
    $workout_plan_html .= "<li>โอเวอร์เฮด เพรส (ดัมเบล) (3 เซ็ต x 12 ครั้ง)</li>";
    $workout_plan_html .= "<li>วิดพื้น (3 เซ็ต x จนหมดแรง)</li>";
    $workout_plan_html .= "</ul>";

    $workout_plan_html .= "<h4 class='text-primary mt-4'>วันที่ 2: หลัง และ แขน</h4>";
    $workout_plan_html .= "<ul>";
    $workout_plan_html .= "<li>เดดลิฟท์ (3 เซ็ต x 5 ครั้ง)</li>";
    $workout_plan_html .= "<li>ลาท พูลดาวน์ (3 เซ็ต x 12 ครั้ง)</li>";
    $workout_plan_html .= "<li>ดัมเบล เคิร์ล (3 เซ็ต x 12 ครั้ง)</li>";
    $workout_plan_html .= "</ul>";
}

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FitLife - สร้างตารางออกกำลังกาย</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- ⭐️ 3. ใช้ CSS ธีมเดียวกับ mainpage ⭐️ -->
    <style>
        :root {
            --primary-color: #1a66c9ff;
            --dark-color: #1a1a1a;
            --light-color: #1f1f1f;
            --box-bg: #2a2a2a;
            --text-color: #e0e0e0;
            --text-muted: #999999;
            --primary-color-darker: #006effff;
            --primary-color-rgb: 61, 90, 128; 
        }
        body {
            font-family: 'Roboto', sans-serif;
            color: var(--text-color);
            background-color: var(--light-color);
            padding-top: 100px; /* กัน Navbar ทับ */
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Oswald', sans-serif;
            color: #ffffff;
            text-transform: uppercase;
        }
        .section-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: 0;
            width: 80px;
            height: 4px;
            background-color: var(--primary-color);
            border-radius: 2px;
        }
        /* Navbar (ย่อส่วนมาจาก mainpage) */
        .navbar {
            background-color: var(--dark-color) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }
        .navbar-brand {
            font-family: 'Oswald', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color) !important;
            text-transform: uppercase;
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
            transition: color 0.3s ease;
            margin: 0 10px;
        }
        .navbar-nav .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        /* สไตล์ฟอร์ม */
        .form-container {
             background-color: var(--box-bg);
             border: 1px solid #333;
             padding: 2.5rem;
             border-radius: 15px;
        }
        .form-label {
            font-weight: 700;
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
            color: var(--text-color);
            margin-bottom: 8px;
            font-size: 1.2rem;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #555;
            background-color: #333;
            color: #fff;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            background-color: #444;
            box-shadow: 0 0 0 0.25rem rgba(var(--primary-color-rgb), 0.25);
            color: #fff;
        }
        /* ปุ่ม */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-family: 'Oswald', sans-serif;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 50px;
            padding: 12px 30px;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        .btn-primary:hover {
            background-color: var(--primary-color-darker);
            border-color: var(--primary-color-darker);
        }
        
        /* ส่วนแสดงผลตาราง */
        .plan-result {
            background-color: var(--box-bg);
            border: 1px solid var(--primary-color);
            padding: 2rem;
            border-radius: 15px;
            margin-top: 2.5rem;
        }
        .plan-result ul {
            list-style-type: none;
            padding-left: 0;
        }
        .plan-result li {
            font-size: 1.1rem;
            padding: 10px;
            border-bottom: 1px solid #444;
        }
        .plan-result li:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>

    <!-- ⭐️ 4. Navbar (ยกมาจาก mainpage) ⭐️ -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="mainpage.php">
                <img src="image/logo.png " alt="" class="navbar-logo">
                FITLIFE
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="mainpage.php#dashboard"><i class="fas fa-tachometer-alt me-1"></i>แดชบอร์ด</a></li>
                    <!-- ทำลิงก์นี้ให้ Active -->
                    <li class="nav-item"><a class="nav-link active" href="plan_generator.php"><i class="fas fa-magic me-1"></i>สร้างตารางฝึก</a></li>
                    <li class="nav-item"><a class="nav-link" href="mainpage.php#courses"><i class="fas fa-dumbbell me-1"></i>คอร์ส</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>ออกจากระบบ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ⭐️ 5. หน้าฟอร์มหลัก ⭐️ -->
    <main class="container my-5">
        <section id="generator">
            <h2 class="section-title">สร้างตารางฝึกอัตโนมัติ</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form class="form-container shadow-lg" method="POST" action="plan_generator.php">
                        
                        <div class="mb-3">
                            <label for="goal" class="form-label">เป้าหมายหลักของคุณ:</label>
                            <select class="form-select" id="goal" name="goal" required>
                                <option value="" disabled selected>-- เลือกเป้าหมาย --</option>
                                <option value="build_muscle">สร้างกล้ามเนื้อ</option>
                                <option value="lose_fat">ลดไขมัน</option>
                                <option value="gain_strength">เพิ่มความแข็งแรง</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="experience" class="form-label">ประสบการณ์ของคุณ:</label>
                            <select class="form-select" id="experience" name="experience" required>
                                <option value="" disabled selected>-- เลือกระดับประสบการณ์ --</option>
                                <option value="มือใหม่">มือใหม่ (น้อยกว่า 6 เดือน)</option>
                                <option value="ปานกลาง">ปานกลาง (6 เดือน - 2 ปี)</option>
                                <option value="ขั้นสูง">ขั้นสูง (มากกว่า 2 ปี)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="frequency" class="form-label">ความถี่ (วัน/สัปดาห์):</label>
                            <select class="form-select" id="frequency" name="frequency" required>
                                <option value="" disabled selected>-- เลือกจำนวนวัน --</option>
                                <option value="3">3 วัน</option>
                                <option value="4">4 วัน</option>
                                <option value="5">5 วัน</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="equipment" class="form-label">อุปกรณ์ที่มี:</label>
                            <select class="form-select" id="equipment" name="equipment" required>
                                <option value="" disabled selected>-- เลือกอุปกรณ์ --</option>
                                <option value="ฟูลยิม">ฟูลยิม (มีทุกอย่าง)</option>
                                <option value="ดัมเบล">มีแค่ดัมเบล/ม้านั่ง</option>
                                <option value="บอดี้เวท">บอดี้เวท (ไม่มีอุปกรณ์)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-3">
                            <i class="fas fa-magic me-2"></i> สร้างตารางฝึกเลย!
                        </button>
                    </form>
                    
                    <!-- ⭐️ 6. ส่วนแสดงผลลัพธ์ (จาก PHP) ⭐️ -->
                    <?php if (!empty($workout_plan_html)): ?>
                        <div class="plan-result fade-in-section is-visible">
                            <?php echo $workout_plan_html; ?>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
