<?php
/*
  ไฟล์ connect.php (สำหรับใบงาน)
  ใช้เชื่อมต่อกับฐานข้อมูล `fitlife_db`
*/

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "fitlife_db"; // ⭐️ ใช้ DB ของโปรเจกต์เราได้

$connect = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}
// echo "Connected successfully"; // (ปิดไว้)
?>