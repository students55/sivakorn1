<?php
session_start(); // ⭐️ ต้องมี session_start() เสมอ

include 'connect.php'; // ⭐️ ต้องมีไฟล์ connect.php

// 1. รับค่า (ตามโจทย์คือรับ 'email')
$email = $_POST['email'];
$password = $_POST['password'];

if (empty($email) || empty($password)) {
    echo "<script>alert('กรุณากรอกอีเมลและรหัสผ่าน'); window.history.back();</script>";
    exit();
}

// 2. แก้ไข SQL (ป้องกัน SQL Injection)
// ⭐️ ใช้ตาราง 'members' ตามโจทย์ใบงาน
$sql = "SELECT * FROM members WHERE email = ?";
$stmt = mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// 3. แก้ไขการตรวจสอบ (ใช้ password_verify)
if ($row = mysqli_fetch_assoc($result)) {
    // -- พบผู้ใช้ (ด้วยอีเมล) --

    if (password_verify($password, $row['password'])) {
        // ** รหัสผ่านถูกต้อง!! **
        
        // 4. เก็บข้อมูลผู้ใช้ลง Session (ตามโจทย์)
        $_SESSION['mem_id'] = $row['id']; 
        $_SESSION['fullname'] = $row['full-name'];
        $_SESSION['email'] = $row['email'];

        // ⭐️⭐️⭐️ นี่คือจุดที่คุณถาม ⭐️⭐️⭐️
        // 5. ส่งผู้ใช้ไปหน้า profile (ส่วนที่ 3)
        header('Location: profile.php');
        exit();

    } else {
        // รหัสผ่านผิด
        echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.history.back();</script>";
        exit();
    }

} else {
    // ไม่พบอีเมลนี้ในระบบ
    echo "<script>alert('ไม่พบอีเมลนี้ในระบบ'); window.history.back();</script>";
    exit();
}
?>