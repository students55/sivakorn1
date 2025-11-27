<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ใบงานที่ 3 - สมัครสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #1f1f1f;
            color: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .form-box {
            background: #2a2a2a;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 500px;
        }
        .form-box h2 {
            font-weight: 700;
            color: #1a66c9ff;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-control {
            background-color: #333;
            border: 1px solid #555;
            color: #fff;
            border-radius: 10px;
            padding: 12px;
        }
        .form-control:focus {
            background-color: #444;
            border-color: #1a66c9ff;
            box-shadow: 0 0 0 0.2rem rgba(26,102,201,0.25);
            color: #fff;
        }
        .btn-primary {
            background-color: #1a66c9ff;
            border: none;
            padding: 12px;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>ใบงานที่ 3: สมัครสมาชิก</h2>
        <form method="POST" action="register_save.php">
            <div class="mb-3">
                <label class="form-label">Username (ชื่อผู้ใช้)</label>
                <input type="text" class="form-control" name="username" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Email (อีเมล)</label>
                <input type="email" class="form-control" name="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Full Name (ชื่อ-นามสกุล)</label>
                <input type="text" class="form-control" name="full_name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone (เบอร์โทร)</label>
                <input type="text" class="form-control" name="phone">
            </div>
            <div class="mb-3">
                <label class="form-label">Password (รหัสผ่าน)</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password (ยืนยันรหัสผ่าน)</label>
                <input type="password" class="form-control" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">สมัครสมาชิก (Register)</button>
        </form>
    </div>
</body>
</html>