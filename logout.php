<?php
session_start();

// 1. ทำลาย Session ทั้งหมด
session_unset();
session_destroy();

// 2. ⭐️ ล้าง Cookie "จำฉันไว้" (ตั้งเวลาให้หมดอายุทันที) ⭐️
if (isset($_COOKIE['remember_me'])) {
    
    setcookie('remember_me', '', time() - 3600, '/');
}

// 3. กลับไปหน้าล็อกอินหลัก
header('Location: logi.php');
exit();
?>  