<?php
include 'connect.php'; // 1. เชื่อมต่อฐานข้อมูล

// 2. รับค่าจากฟอร์ม
$username = $_POST['username'];
$email = $_POST['email'];
$fullname = $_POST['full_name'];
$phone = $_POST['phone'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// 3. ตรวจสอบข้อมูล (Validation)
if (empty($username) || empty($email) || empty($fullname) || empty($password)) {
    echo "กรุณากรอกข้อมูลที่จำเป็น (Username, Email, Full Name, Password) ให้ครบ";
    exit();
}

if ($password != $confirm_password) {
    echo "รหัสผ่านทั้งสองช่องไม่ตรงกัน!";
    exit();
}

// 4. ถ้าทุกอย่างถูกต้อง
// NEW SKILL (Hashing): สร้างรหัสผ่านที่ปลอดภัย
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// NEW SKILL (Prevent SQL Injection): ใช้ Prepared Statements
// (ผมปรับ SQL ให้ตรงกับฟอร์มของเราที่มี 5 ค่า)

// 1. เตรียมคำสั่ง (ใช้ ? placeholder)
$sql = "INSERT INTO members (username, email, `full-name`, phone, password) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($connect, $sql);

if ($stmt) {
    // 2. ผูกค่า (s = string)
    mysqli_stmt_bind_param($stmt, "sssss", $username, $email, $fullname, $phone, $hashed_password);

    // 3. สั่งทำงาน
    if (mysqli_stmt_execute($stmt)) {
        echo "สมัครสมาชิกสำเร็จ!";
        echo "<br><a href='login.html'>ไปหน้าล็อกอิน</a>";
    } else {
        // ตรวจสอบว่า Error เพราะ Email ซ้ำหรือไม่
        if (mysqli_errno($connect) == 1062) { // 1062 คือ Error Code สำหรับ Duplicate entry
            echo "อีเมลนี้ ($email) มีผู้ใช้งานแล้ว";
        } else {
            echo "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . mysqli_error($connect);
        }
    }
} else {
    echo "เกิดข้อผิดพลาดในการเตรียม SQL: " . mysqli_error($connect);
}

?>