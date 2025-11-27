<?php
session_start();

// 1. ตรวจสอบสิทธิ์ Admin (ยามเฝ้าหน้า)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: logi.php");
    exit();
}

// 2. เชื่อมต่อฐานข้อมูล
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "fitlife_db";
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

// === ⭐️ 3.1 ฟีเจอร์ใหม่: เปลี่ยนสิทธิ์ (Toggle Role) ⭐️ ===
if (isset($_GET['toggle_id']) && isset($_GET['current_role'])) {
    $toggle_id = $_GET['toggle_id'];
    $current_role = $_GET['current_role'];
    
    // ป้องกันไม่ให้เปลี่ยนสิทธิ์ตัวเอง (เดี๋ยวเข้าหน้าแอดมินไม่ได้)
    if ($toggle_id != $_SESSION['user_id']) {
        // สลับค่า: ถ้าเป็น user -> เป็น admin, ถ้าเป็น admin -> เป็น user
        $new_role = ($current_role == 'admin') ? 'user' : 'admin';
        
        $sql_update = "UPDATE users SET role = ? WHERE id = ?";
        $stmt = $conn->prepare($sql_update);
        $stmt->bind_param("si", $new_role, $toggle_id);
        $stmt->execute();
    }
    header("Location: admin_manage_users.php");
    exit();
}

// === 3.2 ฟีเจอร์เดิม: ลบสมาชิก ===
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    if ($delete_id != $_SESSION['user_id']) {
        $sql_delete = "DELETE FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql_delete);
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
    }
    header("Location: admin_manage_users.php");
    exit();
}

// 4. ดึงข้อมูลสมาชิกทั้งหมด
$sql = "SELECT * FROM users ORDER BY id ASC"; // เรียงตาม ID
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการสมาชิก - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background-color: #222; color: #ddd; font-family: sans-serif; }
        .table { color: #ddd; vertical-align: middle; }
        .table-dark { background-color: #333; }
        .btn-icon { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; padding: 0; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4">
        <div class="container">
            <a class="navbar-brand" href="admin_page.php"><i class="fas fa-cogs me-2"></i>ADMIN PANEL</a>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-users me-2"></i>รายชื่อสมาชิกทั้งหมด</h2>
            <a href="admin_page.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> กลับหน้าหลัก</a>
        </div>

        <div class="card bg-dark border-secondary">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 text-center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>ชื่อ-นามสกุล</th>
                                <th>สถานะปัจจุบัน</th>
                                <th>เปลี่ยนสิทธิ์</th> <!-- ⭐️ เพิ่มคอลัมน์นี้ -->
                                <th>ลบ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td class="text-start ps-4"><?php echo htmlspecialchars($row['username']); ?></td>
                                        <td class="text-start"><?php echo htmlspecialchars($row['fullname']); ?></td>
                                        
                                        <!-- แสดงสถานะ -->
                                        <td>
                                            <?php if($row['role'] == 'admin'): ?>
                                                <span class="badge bg-danger rounded-pill">Admin</span>
                                            <?php else: ?>
                                                <span class="badge bg-success rounded-pill">User</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- ⭐️ ปุ่มเปลี่ยนสิทธิ์ ⭐️ -->
                                        <td>
                                            <?php if($row['id'] != $_SESSION['user_id']): ?>
                                                <?php if($row['role'] == 'user'): ?>
                                                    <!-- ปุ่มเลื่อนขั้น -->
                                                    <a href="admin_manage_users.php?toggle_id=<?php echo $row['id']; ?>&current_role=user" 
                                                       class="btn btn-sm btn-warning"
                                                       onclick="return confirm('ต้องการแต่งตั้ง <?php echo $row['username']; ?> เป็น Admin หรือไม่?');">
                                                        <i class="fas fa-arrow-up me-1"></i> ตั้งเป็น Admin
                                                    </a>
                                                <?php else: ?>
                                                    <!-- ปุ่มปลด -->
                                                    <a href="admin_manage_users.php?toggle_id=<?php echo $row['id']; ?>&current_role=admin" 
                                                       class="btn btn-sm btn-outline-light"
                                                       onclick="return confirm('ต้องการลดขั้น <?php echo $row['username']; ?> เป็น User ทั่วไปหรือไม่?');">
                                                        <i class="fas fa-arrow-down me-1"></i> ปลดเป็น User
                                                    </a>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- ปุ่มลบ -->
                                        <td>
                                            <?php if($row['id'] != $_SESSION['user_id']): ?>
                                                <a href="admin_manage_users.php?delete_id=<?php echo $row['id']; ?>" 
                                                   class="btn btn-icon btn-danger rounded-circle"
                                                   title="ลบสมาชิก"
                                                   onclick="return confirm('ยืนยันการลบสมาชิก <?php echo $row['username']; ?>?');">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">(คุณ)</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="py-4 text-muted">ไม่พบข้อมูลสมาชิก</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>