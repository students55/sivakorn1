<?php
session_start(); 

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "fitlife_db";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// === ⭐️ 1. ระบบ Auto Login (เช็ค Cookie "จำฉันไว้") ⭐️ ===
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    $token = $_COOKIE['remember_me'];
    
    // ค้นหา user ที่มี token นี้ในฐานข้อมูล
    $sql_auto = "SELECT id, username, fullname, role FROM users WHERE remember_token = ?";
    $stmt_auto = $conn->prepare($sql_auto);
    $stmt_auto->bind_param("s", $token);
    $stmt_auto->execute();
    $result_auto = $stmt_auto->get_result();

    if ($result_auto->num_rows > 0) {
        $row = $result_auto->fetch_assoc();
        
        // ล็อกอินให้อัตโนมัติ (สร้าง Session)
        $_SESSION['username'] = $row['username'];
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['role'] = $row['role'];

        // แยกทางเดินตาม Role
        if ($row['role'] == 'admin') {
            header("Location: admin_page.php");
        } else {
            header("Location: profile.php");
        }
        exit();
    }
}
// === สิ้นสุด Auto Login ===


$error = '';
$success = ''; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // === A. เข้าสู่ระบบ (Login) ===
    if (isset($_POST['login'])) {
        $user = $_POST['username'];
        $pass = $_POST['password'];

        // 1. ดึงข้อมูล user รวมถึง 'role'
        $sql = "SELECT id, username, password, fullname, role FROM users WHERE username=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            // 2. ตรวจสอบรหัสผ่าน
            if (password_verify($pass, $row['password'])) {
                // สร้าง Session
                $_SESSION['username'] = $row['username'];
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['fullname'] = $row['fullname'];
                $_SESSION['role'] = $row['role']; // เก็บ role ไว้เช็คสิทธิ์

                // === ⭐️ 2. สร้าง Cookie ถ้าติ๊ก "จำฉันไว้" ⭐️ ===
                if (isset($_POST['remember'])) {
                    // สร้างรหัสสุ่ม (Token)
                    $token = bin2hex(random_bytes(32)); 
                    
                    // บันทึก Token ลง Database
                    $update_sql = "UPDATE users SET remember_token = ? WHERE id = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param("si", $token, $row['id']);
                    $update_stmt->execute();

                    // ฝัง Cookie ไว้ในเครื่องผู้ใช้ (อยู่ได้ 30 วัน)
                    setcookie('remember_me', $token, time() + (86400 * 30), "/");
                }

                // === ⭐️ 3. แยกทางเดิน (Redirect) ⭐️ ===
                if ($row['role'] == 'admin') {
                    header("Location: admin_page.php"); // แอดมินไปหน้านี้
                } else {
                    header("Location: profile.php"); // User ทั่วไปไปหน้านี้
                }
                exit();

            } else {
                $error = "Username หรือ Password ไม่ถูกต้อง!";
            }
        } else {
            $error = "Username หรือ Password ไม่ถูกต้อง!";
        }
    }

    // === B. สมัครสมาชิก (Register) ===
    elseif (isset($_POST['register'])) {
        $user = $_POST['username'];
        $fullname = $_POST['fullname']; 
        $pass1 = $_POST['password'];
        $pass2 = $_POST['confirm_password'];

        if ($pass1 != $pass2) {
            $error = "รหัสผ่านทั้งสองช่องไม่ตรงกัน!";
        } 
        elseif (strlen($pass1) < 6) {
             $error = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
        }
        else {
            // เช็ค Username ซ้ำ
            $sql_check = "SELECT id FROM users WHERE username = ?";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("s", $user);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();

            if ($result_check->num_rows > 0) {
                $error = "Username นี้มีผู้ใช้งานแล้ว!";
            } else {
                // บันทึกลง DB (Hash รหัสผ่าน)
                $hashed_password = password_hash($pass1, PASSWORD_DEFAULT);
                // หมายเหตุ: role จะเป็น 'user' โดยอัตโนมัติตามค่า Default ใน DB
                $sql_insert = "INSERT INTO users (username, fullname, password) VALUES (?, ?, ?)";
                $stmt_insert = $conn->prepare($sql_insert);
                $stmt_insert->bind_param("sss", $user, $fullname, $hashed_password);
                
                if ($stmt_insert->execute()) {
                    $success = "สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ";
                } else {
                    $error = "เกิดข้อผิดพลาด: " . $conn->error;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FitLife - Login / Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #007bff; 
            --dark-bg: #121212;
            --light-dark-bg: #1e1e1e;
            --box-bg: #2a2a2a;
            --input-bg: #333;
            --text-color: #f0f0f0;
            --text-muted: #888;
        }
        body {
            font-family: 'Open Sans', sans-serif;
            background: linear-gradient(135deg, var(--dark-bg), var(--light-dark-bg));
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-color);
        }
        .login-box {
            background-color: var(--box-bg);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            width: 380px;
            text-align: center;
        }
        .login-box h2 {
            font-family: 'Poppins', sans-serif;
            margin-bottom: 30px;
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 2rem;
        }
        .login-box h2 .highlight {
            color: var(--primary-color);
        }
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }
        .input-group .form-control {
            background-color: var(--input-bg);
            border: 1px solid #444;
            border-radius: 10px;
            padding: 12px 15px 12px 45px;
            color: #fff;
            width: 100%;
            transition: all 0.3s ease;
        }
        .input-group .form-control:focus {
            background-color: #444;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25); 
            outline: none;
        }
        .input-group .icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            transition: color 0.3s ease;
        }
        .input-group .form-control:focus + .icon {
            color: var(--primary-color);
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: var(--primary-color);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            color: white;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-login:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .error { color: #ff7b7b; margin-bottom: 15px; font-weight: 600; }
        .success { color: #7bff7b; margin-bottom: 15px; font-weight: 600; }
        .login-box p { color: var(--text-muted); margin-top: 25px; }
        .login-box p a { color: var(--primary-color); text-decoration: none; font-weight: 600; cursor: pointer; }
        .login-box p a:hover { color: #fff; text-decoration: underline; }
        .form-check { text-align: left; margin-bottom: 15px; padding-left: 30px; }
        .form-check-input { background-color: #444; border-color: #666; }
        .form-check-label { color: var(--text-muted); font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 id="formTitle">FIT<span class="highlight">LIFE</span> LOGIN</h2>
        
        <?php if($error) echo "<div class='error'>$error</div>"; ?>
        <?php if($success) echo "<div class='success'>$success</div>"; ?>
        
        <!-- ฟอร์ม 1: LOGIN -->
        <form method="post" action="logi.php" id="loginForm">
            <div class="input-group">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
                <i class="fas fa-user icon"></i>
            </div>
            <div class="input-group">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
                <i class="fas fa-lock icon"></i>
            </div>

            <!-- Checkbox จำฉันไว้ -->
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="rememberCheck">
                <label class="form-check-label" for="rememberCheck">
                    จำฉันไว้ในระบบ (Remember Me)
                </label>
            </div>

            <button type="submit" name="login" class="btn-login">Login</button>
        </form>

        <!-- ฟอร์ม 2: REGISTER -->
        <form method="post" action="logi.php" id="registerForm" style="display:none;">
             <div class="input-group">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
                <i class="fas fa-user icon"></i>
            </div>
             <div class="input-group">
                <input type="text" name="fullname" class="form-control" placeholder="ชื่อ-นามสกุล (Full Name)" required>
                <i class="fas fa-id-card icon"></i>
            </div>
            <div class="input-group">
                <input type="password" name="password" class="form-control" placeholder="Password (อย่างน้อย 6 ตัว)" required>
                <i class="fas fa-lock icon"></i>
            </div>
             <div class="input-group">
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
                <i class="fas fa-check-circle icon"></i>
            </div>
            <button type="submit" name="register" class="btn-login">Register</button>
        </form>
        
        <p class="mt-3" id="registerLink">ยังไม่มีบัญชี? <a id="showRegister">สมัครสมาชิก</a></p>
        <p class="mt-3" id="loginLink" style="display:none;">มีบัญชีอยู่แล้ว? <a id="showLogin">กลับไปล็อกอิน</a></p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        const showRegisterBtn = document.getElementById('showRegister');
        const showLoginBtn = document.getElementById('showLogin');
        const registerLinkP = document.getElementById('registerLink');
        const loginLinkP = document.getElementById('loginLink');
        const title = document.getElementById('formTitle'); 

        showRegisterBtn.addEventListener('click', function() {
            loginForm.style.display = 'none';
            registerForm.style.display = 'block';
            registerLinkP.style.display = 'none';
            loginLinkP.style.display = 'block';
            title.innerHTML = 'FIT<span class="highlight">LIFE</span> REGISTER';
        });

        showLoginBtn.addEventListener('click', function() {
            registerForm.style.display = 'none';
            loginForm.style.display = 'block';
            loginLinkP.style.display = 'none';
            registerLinkP.style.display = 'block';
            title.innerHTML = 'FIT<span class="highlight">LIFE</span> LOGIN';
        });
        
        <?php if (isset($_POST['register']) && !empty($error)) {
            echo "showRegisterBtn.click();";
        } ?>
        
        <?php if (isset($_POST['register']) && !empty($success)) {
            echo "showLoginBtn.click();";
        } ?>
    </script>
</body>
</html>