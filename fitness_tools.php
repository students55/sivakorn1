<?php
session_start();

// 1. ตรวจสอบว่าล็อกอินหรือยัง
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. เชื่อมต่อ DB
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "fitlife_db";
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// === 3. ฟังก์ชันผู้ช่วย (ดึง 'name_en' ถูกต้องแล้ว) ===
function getExercises($conn, $body_part, $equipment_array, $difficulty, $limit) {
    $placeholders = implode(',', array_fill(0, count($equipment_array), '?'));
    $types = str_repeat('s', count($equipment_array)) . 'ssi';
    $params = [...$equipment_array, $body_part, $difficulty, $limit];
    
    $sql = "SELECT name_en, gif_url FROM exercises 
            WHERE equipment IN ($placeholders)
            AND body_part = ? 
            AND difficulty = ? 
            ORDER BY RAND() 
            LIMIT ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $exercises = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $exercises[] = ['name' => $row['name_en'], 'gif' => $row['gif_url']];
        }
    } else {
        $exercises[] = ['name' => "(No $body_part exercise found for criteria)", 'gif' => ''];
    }
    return $exercises;
}

// === 4. Logic การจัดการ POST (สำหรับ 2 ฟอร์ม) ===

$calculator_message = ""; 
$workout_plan_html = ""; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // --- 4A. ถ้าปุ่ม 'submit_calculator' ถูกกด ---
    if (isset($_POST['submit_calculator'])) {
        $age = $_POST['age'];
        $sex = $_POST['sex'];
        $height = $_POST['height'];
        $weight = $_POST['weight']; 
        $activity = $_POST['activity_level'];
        $goal = $_POST['goal'];
        $experience = $_POST['experience'];
        $equipment = $_POST['equipment'];

        $sql_profile = "INSERT INTO user_profile (user_id, age, sex, height_cm, activity_level, goal, experience, equipment) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE 
                        age = VALUES(age), sex = VALUES(sex), height_cm = VALUES(height_cm), 
                        activity_level = VALUES(activity_level), goal = VALUES(goal),
                        experience = VALUES(experience), equipment = VALUES(equipment)";
        $stmt_profile = $conn->prepare($sql_profile);
        $stmt_profile->bind_param("issddsss", $user_id, $age, $sex, $height, $activity, $goal, $experience, $equipment);
        $stmt_profile->execute();

        $height_m = $height / 100;
        $bmi = $weight / ($height_m * $height_m);
        $sql_stats = "INSERT INTO user_stats (user_id, weight_kg, bmi) VALUES (?, ?, ?)";
        $stmt_stats = $conn->prepare($sql_stats);
        $stmt_stats->bind_param("idd", $user_id, $weight, $bmi);
        $stmt_stats->execute();
        
        $calculator_message = "บันทึกข้อมูลของคุณเรียบร้อยแล้ว!";
    }

    // --- 4B. ถ้าปุ่ม 'submit_generator' ถูกกด ---
    if (isset($_POST['submit_generator'])) {
        $goal = $_POST['gen_goal'];
        $experience = $_POST['gen_experience'];
        $frequency = (int)$_POST['gen_frequency'];
        $equipment_input = $_POST['gen_equipment'];

        $equipment_array = [];
        if ($equipment_input == 'ฟูลยิม') { $equipment_array = ['บาร์เบล', 'ดัมเบล', 'แมชชีน', 'เคเบิล', 'บอดี้เวท']; }
        elseif ($equipment_input == 'ดัมเบล') { $equipment_array = ['ดัมเบล', 'บอดี้เวท']; }
        else { $equipment_array = ['บอดี้เวท']; }

        $rep_range = ""; $sets = 3;
        if ($goal == 'build_muscle') { $rep_range = "8-12 ครั้ง"; $sets = 3; }
        elseif ($goal == 'gain_strength') { $rep_range = "3-6 ครั้ง"; $sets = 5; }
        else { $rep_range = "12-15 ครั้ง"; $sets = 3; }
        $set_rep_string = "($sets เซ็ต x $rep_range)";

        $workout_plan_html = "<h3 class='mt-5 text-center'>ตารางฝึกที่สร้างสำหรับคุณ</h3>";
        $workout_plan_html .= "<p class='text-center'>เป้าหมาย: $goal, ประสบการณ์: $experience, $frequency วัน/สัปดาห์</p>";

        function createExerciseListItem($exercise, $set_rep_string) {
            $name = htmlspecialchars($exercise['name']);
            $gif = htmlspecialchars($exercise['gif']);
            return "<li><a href='#' class='exercise-link' data-bs-toggle='modal' data-bs-target='#exerciseModal' data-name='$name' data-gif='$gif'>$name</a> $set_rep_string</li>";
        }

        $week_days = ['วันจันทร์', 'วันอังคาร', 'วันพุธ', 'วันพฤหัสบดี', 'วันศุกร์', 'วันเสาร์', 'วันอาทิตย์'];
        $plan_schedule = []; 

        switch ($frequency) {
            case 3:
                $plan_schedule = ['Full Body (Program A)', 'พัก', 'Full Body (Program B)', 'พัก', 'Full Body (Program A)', 'พัก', 'พัก'];
                break;
            case 4:
                $plan_schedule = ['ส่วนบน (Upper Body A)', 'ส่วนล่าง (Lower Body A)', 'พัก', 'ส่วนบน (Upper Body B)', 'ส่วนล่าง (Lower Body B)', 'พัก', 'พัก'];
                break;
            case 5:
                $plan_schedule = ['อก', 'หลัง', 'ขา', 'พัก', 'ไหล่', 'แขนและหน้าท้อง', 'พัก'];
                break;
        }

        foreach ($week_days as $index => $day_name) {
            $program_name = $plan_schedule[$index];
            $workout_plan_html .= "<h4 class='text-primary mt-4'>$day_name: $program_name</h4>";
            
            if ($program_name == 'พัก') {
                $workout_plan_html .= "<ul><li style='border-bottom: none; color: var(--text-muted);'>วันพักผ่อน (Rest Day)</li></ul>";
                continue;
            }

            $workout_plan_html .= "<ul>";
            if (str_contains($program_name, 'Full Body')) {
                foreach (getExercises($conn, 'ขา', $equipment_array, $experience, 1) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
                foreach (getExercises($conn, 'อก', $equipment_array, $experience, 1) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
                foreach (getExercises($conn, 'หลัง', $equipment_array, $experience, 1) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
                foreach (getExercises($conn, 'ไหล่', $equipment_array, $experience, 1) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
            } 
            elseif (str_contains($program_name, 'ส่วนบน')) {
                foreach (getExercises($conn, 'อก', $equipment_array, $experience, 2) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
                foreach (getExercises($conn, 'หลัง', $equipment_array, $experience, 2) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
                foreach (getExercises($conn, 'ไหล่', $equipment_array, $experience, 1) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
                foreach (getExercises($conn, 'แขน', $equipment_array, $experience, 1) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
            } 
            elseif (str_contains($program_name, 'ส่วนล่าง')) {
                foreach (getExercises($conn, 'ขา', $equipment_array, $experience, 3) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
                foreach (getExercises($conn, 'หน้าท้อง', $equipment_array, $experience, 2) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
            }
            elseif ($program_name == 'อก') { foreach (getExercises($conn, 'อก', $equipment_array, $experience, 5) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string); }
            elseif ($program_name == 'หลัง') { foreach (getExercises($conn, 'หลัง', $equipment_array, $experience, 5) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string); }
            elseif ($program_name == 'ขา') { foreach (getExercises($conn, 'ขา', $equipment_array, $experience, 5) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string); }
            elseif ($program_name == 'ไหล่') { foreach (getExercises($conn, 'ไหล่', $equipment_array, $experience, 5) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string); }
            elseif ($program_name == 'แขนและหน้าท้อง') {
                foreach (getExercises($conn, 'แขน', $equipment_array, $experience, 3) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
                foreach (getExercises($conn, 'หน้าท้อง', $equipment_array, $experience, 2) as $ex) $workout_plan_html .= createExerciseListItem($ex, $set_rep_string);
            }
            $workout_plan_html .= "</ul>";
        }

        if ($goal == 'lose_fat') {
            $workout_plan_html .= "<div class='alert alert-warning mt-3'><h4 class='text-warning mt-2'><i class='fas fa-running me-2'></i>คำแนะนำคาร์ดิโอ (สำหรับลดไขมัน)</h4>";
            $workout_plan_html .= "<ul class='mb-0'><li>เพิ่มการคาร์ดิโอ (เช่น วิ่ง, ปั่นจักรยาน, เดินเร็ว) 2-3 วันต่อสัปดาห์</li><li>ทำครั้งละ 20-30 นาที หลังเล่นเวท หรือในวันพัก</li></ul></div>";
        }
    }
}

// === 5. (GET) ดึงข้อมูลโปรไฟล์ล่าสุดมาเติมในฟอร์ม ===
$profile_data = [
    'age' => '', 'sex' => '', 'height_cm' => '', 
    'activity_level' => '1.2', 'goal' => 'maintain',
    'experience' => 'มือใหม่', 'equipment' => 'ฟูลยิม'
];
$sql_get = "SELECT age, sex, height_cm, activity_level, goal, experience, equipment FROM user_profile WHERE user_id = ?";
$stmt_get = $conn->prepare($sql_get);
$stmt_get->bind_param("i", $user_id);
$stmt_get->execute();
$result_get = $stmt_get->get_result();
if ($result_get->num_rows > 0) {
    $profile_data = $result_get->fetch_assoc();
}

// 6. ดึง "น้ำหนักล่าสุด"
$latest_weight = '';
$sql_weight = "SELECT weight_kg FROM user_stats WHERE user_id = ? ORDER BY log_date DESC LIMIT 1";
$stmt_weight = $conn->prepare($sql_weight);
$stmt_weight->bind_param("i", $user_id);
$stmt_weight->execute();
$result_weight = $stmt_weight->get_result();
if ($result_weight->num_rows > 0) {
    $latest_weight = $result_weight->fetch_assoc()['weight_kg'];
}

// 7. ดึงค่า Default สำหรับ Generator จาก $profile_data
$gen_goal_default = $profile_data['goal'];
$gen_experience_default = $profile_data['experience'];
$gen_equipment_default = $profile_data['equipment'];

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FitLife - เครื่องมือฟิตเนส</title>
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
            --text-muted: #999999;
            --primary-color-darker: #006effff;
            --primary-color-rgb: 61, 90, 128; 
            --text-success: #28a745;
            --text-warning: #ffc107;
            --text-danger: #dc3545;
        }
        body { font-family: 'Roboto', sans-serif; color: var(--text-color); background-color: var(--light-color); padding-top: 100px; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Oswald', sans-serif; color: #ffffff; text-transform: uppercase; }
        
        .section-title { font-size: 3rem; font-weight: 700; margin-bottom: 40px; text-align: center; position: relative; padding-bottom: 15px; }
        .section-title::after { content: ''; position: absolute; left: 50%; transform: translateX(-50%); bottom: 0; width: 80px; height: 4px; background-color: var(--primary-color); border-radius: 2px; }
        
        .title-with-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap; 
            margin-bottom: 1rem;
        }
        .title-with-logo img {
            height: 80px; /* ⭐️ ปรับขนาดโลโก้ให้ใหญ่ขึ้น ⭐️ */
            width: auto;
            margin-right: 20px; /* ⭐️ ปรับระยะห่าง ⭐️ */
        }
        .title-with-logo h2 {
            margin-bottom: 0;
        }
        
        .section-divider {
            border: 0;
            border-top: 2px solid var(--box-bg);
            margin: 4rem 0;
        }

        .navbar { background-color: var(--dark-color) !important; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5); }
        .navbar-brand { font-family: 'Oswald', sans-serif; font-size: 2.5rem; font-weight: 700; color: var(--primary-color) !important; text-transform: uppercase; display: flex; align-items: center; }
        .navbar-logo { height: 45px; width: auto; margin-right: 10px; }
        .navbar-nav .nav-link { color: rgba(255, 255, 255, 0.7) !important; font-weight: 700; font-family: 'Oswald', sans-serif; text-transform: uppercase; transition: color 0.3s ease; margin: 0 10px; }
        .navbar-nav .nav-link:hover { color: var(--primary-color) !important; }
        
        .form-container { background-color: var(--box-bg); border: 1px solid #333; padding: 2.5rem; border-radius: 15px; }
        .form-label { font-weight: 700; font-family: 'Oswald', sans-serif; text-transform: uppercase; color: var(--text-color); margin-bottom: 8px; font-size: 1.2rem; }
        .form-control, .form-select { border-radius: 10px; padding: 12px 15px; border: 1px solid #555; background-color: #333; color: #fff; transition: all 0.3s ease; }
        .form-control:focus, .form-select:focus { border-color: var(--primary-color); background-color: #444; box-shadow: 0 0 0 0.25rem rgba(var(--primary-color-rgb), 0.25); color: #fff; }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); font-family: 'Oswald', sans-serif; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; border-radius: 50px; padding: 12px 30px; transition: all 0.3s ease; font-size: 1.1rem; }
        .btn-primary:hover { background-color: var(--primary-color-darker); border-color: var(--primary-color-darker); }
        
        .result-container { display: none; background-color: var(--box-bg); border: 1px solid var(--primary-color); padding: 2rem; border-radius: 15px; margin-top: 2.5rem; }
        .result-container h3 { font-size: 1.5rem; }
        .result-container .big-number { font-size: 3rem; font-weight: 700; color: var(--primary-color); }
        .result-container .goal-box { background-color: #111; padding: 1.5rem; border-radius: 10px; margin-top: 1rem; }
        .result-container .goal-box h4 { color: var(--text-success); }
        .result-container .goal-box .big-goal-number { font-size: 3.5rem; font-weight: 700; }
        
        /* ⭐️ ปรับปรุงให้อ่านง่ายขึ้น ⭐️ */
        .result-container .goal-box p#mealPlan {
            font-size: 1rem; /* ⭐️ ปรับขนาด font ให้ใหญ่ขึ้น ⭐️ */
            color: var(--text-color); /* ⭐️ เปลี่ยนสีให้ชัดเจนขึ้น ⭐️ */
            font-style: normal;
            font-weight: 500; /* ⭐️ ทำให้ดูเด่นขึ้น ⭐️ */
            margin-top: 2; /* ⭐️ กระชับพื้นที่ ⭐️ */
        }
        .result-container .goal-box h4.mt-2 {
            margin-bottom: 1rem; /* ⭐️ เพิ่มระยะห่างกับข้อความข้างล่าง ⭐️ */
        }

        .plan-result { background-color: var(--box-bg); border: 1px solid var(--primary-color); padding: 2rem; border-radius: 15px; margin-top: 2.5rem; }
        .plan-result ul { list-style-type: none; padding-left: 0; margin-bottom: 0; }
        .plan-result li { font-size: 1.1rem; padding: 10px; border-bottom: 1px solid #444; }
        .plan-result li:last-child { border-bottom: none; }
        .alert-warning { background-color: #332701; border-color: #664d03; color: var(--text-warning); }
        .alert-warning .text-warning { color: var(--text-warning) !important; }
        
        .exercise-link { color: var(--text-color); text-decoration: none; font-weight: 700; border-bottom: 2px dotted var(--primary-color); transition: all 0.3s ease; }
        .exercise-link:hover { color: var(--primary-color); border-bottom-style: solid; }
        .modal-content { background-color: var(--box-bg); border: 1px solid var(--primary-color); }
        .modal-header { border-bottom: 1px solid #555; }
        .modal-body img { max-width: 100%; height: auto; border-radius: 10px; background-color: #fff; }
        .modal-title { color: var(--primary-color); }
        .btn-close { background-color: #fff; }
        .text-success { color: var(--text-success) !important; }
        .text-warning { color: var(--text-warning) !important; }
        .text-danger { color: var(--text-danger) !important; }
        .fade-in-section { opacity: 0; transform: translateY(20px); transition: opacity 0.6s ease-out, transform 0.6s ease-out; }
        .fade-in-section.is-visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="mainpage.php">
                <img src="image/logo.png" alt="FitLife Logo" class="navbar-logo">
                FITLIFE
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="mainpage.php#dashboard"><i class="fas fa-tachometer-alt me-1"></i>แดชบอร์ด</a></li>
                    <li class="nav-item"><a class="nav-link active" href="fitness_tools.php"><i class="fas fa-calculator me-1"></i>เครื่องมือ</a></li>
                    <li class="nav-item"><a class="nav-link" href="mainpage.php#courses"><i class="fas fa-dumbbell me-1"></i>คอร์ส</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>ออกจากระบบ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5">
        
        <section id="calculator-section">
            <div class="title-with-logo">
                <img src="image/logo.png" alt="FitLife Logo">
                <h2 class="section-title" style="margin-bottom: 0; border: none;">เครื่องคำนวณสุขภาพ</h2>
            </div>
            <p class="text-center text-muted mt-2 mb-4">คำนวณ BMI, TDEE และแคลอรีที่เหมาะกับคุณ (ข้อมูลจะถูกบันทึกไว้)</p>

            <?php if(!empty($calculator_message)): ?>
                <div class="alert alert-success text-center"><?php echo $calculator_message; ?></div>
            <?php endif; ?>

            <div class="row">
                <!-- คอลัมน์กรอกข้อมูล (Calculator) --><div class="col-lg-6 mb-4 mb-lg-0">
                    <form class="form-container shadow-lg h-100" method="POST" action="fitness_tools.php">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label for="height" class="form-label">ส่วนสูง (cm)</label><input type="number" class="form-control" id="height" name="height" value="<?php echo htmlspecialchars($profile_data['height_cm']); ?>" required></div>
                            <div class="col-md-6 mb-3"><label for="weight" class="form-label">น้ำหนัก (kg)</label><input type="number" class="form-control" id="weight" name="weight" value="<?php echo htmlspecialchars($latest_weight); ?>" required></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3"><label for="age" class="form-label">อายุ (ปี)</label><input type="number" class="form-control" id="age" name="age" value="<?php echo htmlspecialchars($profile_data['age']); ?>" required></div>
                            <div class="col-md-6 mb-3"><label for="sex" class="form-label">เพศ</label><select class="form-select" id="sex" name="sex" required><option value="male" <?php echo ($profile_data['sex'] == 'male') ? 'selected' : ''; ?>>ชาย</option><option value="female" <?php echo ($profile_data['sex'] == 'female') ? 'selected' : ''; ?>>หญิง</option></select></div>
                        </div>
                        <div class="mb-3"><label for="activity_level" class="form-label">กิจกรรม (Activity Level)</label><select class="form-select" id="activity_level" name="activity_level" required><option value="1.2" <?php echo ($profile_data['activity_level'] == '1.2') ? 'selected' : ''; ?>>ไม่ออกกำลังกายเลย</option><option value="1.375" <?php echo ($profile_data['activity_level'] == '1.375') ? 'selected' : ''; ?>>ออกกำลังกายเบาๆ (1-3 วัน/สัปดาห์)</option><option value="1.55" <?php echo ($profile_data['activity_level'] == '1.55') ? 'selected' : ''; ?>>ออกกำลังกายปานกลาง (3-5 วัน/สัปดาห์)</option><option value="1.725" <?php echo ($profile_data['activity_level'] == '1.725') ? 'selected' : ''; ?>>ออกกำลังกายหนัก (6-7 วัน/สัปดาห์)</option><option value="1.9" <?php echo ($profile_data['activity_level'] == '1.9') ? 'selected' : ''; ?>>ออกกำลังกายหนักมาก (ทุกวัน/เช้าเย็น)</option></select></div>
                        <div class="mb-3"><label for="goal" class="form-label">เป้าหมายหลัก</label><select class="form-select" id="goal" name="goal" required><option value="lose_fat" <?php echo ($profile_data['goal'] == 'lose_fat') ? 'selected' : ''; ?>>ลดไขมัน</option><option value="maintain" <?php echo ($profile_data['goal'] == 'maintain') ? 'selected' : ''; ?>>รักษาน้ำหนัก</option><option value="build_muscle" <?php echo ($profile_data['goal'] == 'build_muscle') ? 'selected' : ''; ?>>สร้างกล้ามเนื้อ</option></select></div>
                        <div class="mb-3"><label for="experience" class="form-label">ประสบการณ์ของคุณ:</label><select class="form-select" id="experience" name="experience" required><option value="มือใหม่" <?php echo ($profile_data['experience'] == 'มือใหม่') ? 'selected' : ''; ?>>มือใหม่ (น้อยกว่า 6 เดือน)</option><option value="ปานกลาง" <?php echo ($profile_data['experience'] == 'ปานกลาง') ? 'selected' : ''; ?>>ปานกลาง (6 เดือน - 2 ปี)</option><option value="ขั้นสูง" <?php echo ($profile_data['experience'] == 'ขั้นสูง') ? 'selected' : ''; ?>>ขั้นสูง (มากกว่า 2 ปี)</option></select></div>
                        <div class="mb-3"><label for="equipment" class="form-label">อุปกรณ์ที่มี:</label><select class="form-select" id="equipment" name="equipment" required><option value="ฟูลยิม" <?php echo ($profile_data['equipment'] == 'ฟูลยิม') ? 'selected' : ''; ?>>ฟูลยิม (มีทุกอย่าง)</option><option value="ดัมเบล" <?php echo ($profile_data['equipment'] == 'ดัมเบล') ? 'selected' : ''; ?>>มีแค่ดัมเบล/ม้านั่ง</option><option value="บอดี้เวท" <?php echo ($profile_data['equipment'] == 'บอดี้เวท') ? 'selected' : ''; ?>>บอดี้เวท (ไม่มีอุปกรณ์)</option></select></div>
                        <button type="submit" name="submit_calculator" class="btn btn-primary w-100 mt-3">
                            <i class="fas fa-save me-2"></i> บันทึกและคำนวณ
                        </button>
                    </form>
                </div>
                <!-- คอลัมน์แสดงผลลัพธ์ (Calculator) --><div class="col-lg-6">
                    <div class="result-container h-100" id="result-container">
                        <h3 class="text-center mb-4">ผลลัพธ์ของคุณ</h3>
                        <div class="text-center mb-3"><h3>BMI (ดัชนีมวลกาย)</h3><span id="bmiValue" class="big-number">0</span><h4 id="bmiCategory" class="mt-2">...</h4></div>
                        <hr style="color: #555;">
                        <div class="text-center mb-3"><h3>TDEE (แคลอรีที่เผาผลาญ/วัน)</h3><span id="tdeeValue" class="big-number">0</span><h4 class="mt-2 text-muted" style="font-size: 1.2rem; text-transform: none;">(BMR: <span id="bmrValue">0</span> kcal)</h4></div>
                        <hr style="color: #555;">
                        <div class="text-center goal-box"><h4>เป้าหมายของคุณ: <span id="goalText">...</span></h4><div id="goalValue" class="big-goal-number">0</div><h4 class="mt-2 mb-4">Kcal / วัน</h4><p id="mealPlan" class="mt-2"></p></div>
                    </div>
                </div>
            </div>
        </section>
        
        <hr class="section-divider">

        <section id="generator-section">
            <h2 class="section-title">สร้างตารางออกกำลังกาย</h2>
            <p class="text-center text-muted mt-2 mb-4">สร้างตารางฝึก 7 วัน (จันทร์-อาทิตย์) อัตโนมัติจากโปรไฟล์ของคุณ</p>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <form class="form-container shadow-lg" method="POST" action="fitness_tools.php#generator-section">
                        <p class="text-muted text-center mb-4">ข้อมูลด้านล่างถูกดึงมาจากโปรไฟล์ของคุณ (จากส่วนคำนวณ) คุณสามารถปรับเปลี่ยนและกดสร้างตารางได้เลย</p>
                        
                        <div class="mb-3"><label for="gen_goal" class="form-label">เป้าหมายหลัก:</label><select class="form-select" id="gen_goal" name="gen_goal" required><option value="build_muscle" <?php echo ($gen_goal_default == 'build_muscle') ? 'selected' : ''; ?>>สร้างกล้ามเนื้อ</option><option value="lose_fat" <?php echo ($gen_goal_default == 'lose_fat') ? 'selected' : ''; ?>>ลดไขมัน</option><option value="gain_strength" <?php echo ($gen_goal_default == 'gain_strength') ? 'selected' : ''; ?>>เพิ่มความแข็งแรง</option></select></div>
                        <div class="mb-3"><label for="gen_experience" class="form-label">ประสบการณ์:</label><select class="form-select" id="gen_experience" name="gen_experience" required><option value="มือใหม่" <?php echo ($gen_experience_default == 'มือใหม่') ? 'selected' : ''; ?>>มือใหม่ (น้อยกว่า 6 เดือน)</option><option value="ปานกลาง" <?php echo ($gen_experience_default == 'ปานกลาง') ? 'selected' : ''; ?>>ปานกลาง (6 เดือน - 2 ปี)</option><option value="ขั้นสูง" <?php echo ($gen_experience_default == 'ขั้นสูง') ? 'selected' : ''; ?>>ขั้นสูง (มากกว่า 2 ปี)</option></select></div>
                        <div class="mb-3"><label for="gen_frequency" class="form-label">ความถี่ (วัน/สัปดาห์):</label><select class="form-select" id="gen_frequency" name="gen_frequency" required><option value="3" <?php echo (isset($_POST['gen_frequency']) && $_POST['gen_frequency'] == '3') ? 'selected' : ''; ?>>3 วัน</option><option value="4" <?php echo (isset($_POST['gen_frequency']) && $_POST['gen_frequency'] == '4') ? 'selected' : ''; ?>>4 วัน</option><option value="5" <?php echo (isset($_POST['gen_frequency']) && $_POST['gen_frequency'] == '5') ? 'selected' : ''; ?>>5 วัน</option></select></div>
                        <div class="mb-3"><label for="gen_equipment" class="form-label">อุปกรณ์ที่มี:</label><select class="form-select" id="gen_equipment" name="gen_equipment" required><option value="ฟูลยิม" <?php echo ($gen_equipment_default == 'ฟูลยิม') ? 'selected' : ''; ?>>ฟูลยิม (มีทุกอย่าง)</option><option value="ดัมเบล" <?php echo ($gen_equipment_default == 'ดัมเบล') ? 'selected' : ''; ?>>มีแค่ดัมเบล/ม้านั่ง</option><option value="บอดี้เวท" <?php echo ($gen_equipment_default == 'บอดี้เวท') ? 'selected' : ''; ?>>บอดี้เวท (ไม่มีอุปกรณ์)</option></select></div>
                        <button type="submit" name="submit_generator" class="btn btn-primary w-100 mt-3">
                            <i class="fas fa-magic me-2"></i> สร้างตารางฝึกเลย!
                        </button>
                    </form>
                    
                    <?php if (!empty($workout_plan_html)): ?>
                        <div class="plan-result fade-in-section is-visible">
                            <?php echo $workout_plan_html; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

    </main>

    <div class="modal fade" id="exerciseModal" tabindex="-1" aria-labelledby="exerciseModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exerciseModalLabel">...</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <p id="exerciseModalError" class="text-muted mt-3" style="display: none;">(ไม่มี GIF สำหรับท่านี้)</p>
          </div>
        </div>
      </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        
        // --- ส่วนของ Calculator ---
        function getFormValues() {
            return {
                height: parseFloat(document.getElementById('height').value),
                weight: parseFloat(document.getElementById('weight').value),
                age: parseInt(document.getElementById('age').value),
                sex: document.getElementById('sex').value,
                activity: parseFloat(document.getElementById('activity_level').value),
                goal: document.getElementById('goal').value
            };
        }
        function calculateAll() {
            const values = getFormValues();
            if (!values.height || !values.weight || !values.age) { return false; }
            const heightInMeters = values.height / 100;
            const bmi = values.weight / (heightInMeters * heightInMeters);
            const bmiRounded = bmi.toFixed(1);
            document.getElementById('bmiValue').textContent = bmiRounded;
            const bmiCategorySpan = document.getElementById('bmiCategory');
            bmiCategorySpan.classList.remove('text-warning', 'text-success', 'text-danger');
            if (bmi < 18.5) { bmiCategorySpan.textContent = 'น้ำหนักน้อยกว่าเกณฑ์'; bmiCategorySpan.classList.add('text-warning'); }
            else if (bmi >= 18.5 && bmi <= 24.9) { bmiCategorySpan.textContent = 'สมส่วน / สุขภาพดี'; bmiCategorySpan.classList.add('text-success'); }
            else if (bmi >= 25 && bmi <= 29.9) { bmiCategorySpan.textContent = 'น้ำหนักเกิน (ท้วม)'; bmiCategorySpan.classList.add('text-warning'); }
            else { bmiCategorySpan.textContent = 'โรคอ้วน'; bmiCategorySpan.classList.add('text-danger'); }
            let bmr = (10 * values.weight) + (6.25 * values.height) - (5 * values.age);
            if (values.sex === 'male') { bmr += 5; } else { bmr -= 161; }
            bmr = Math.round(bmr);
            document.getElementById('bmrValue').textContent = bmr;
            const tdee = Math.round(bmr * values.activity);
            document.getElementById('tdeeValue').textContent = tdee.toLocaleString();
            let targetCalories = tdee;
            let goalText = "รักษาน้ำหนัก";
            let goalColor = "text-warning";
            if (values.goal === 'lose_fat') { targetCalories = tdee - 500; goalText = "ลดไขมัน"; goalColor = "text-danger"; }
            else if (values.goal === 'build_muscle') { targetCalories = tdee + 300; goalText = "สร้างกล้ามเนื้อ"; goalColor = "text-success"; }
            targetCalories = Math.round(targetCalories);
            document.getElementById('goalText').textContent = goalText;
            document.getElementById('goalValue').textContent = targetCalories.toLocaleString();
            const goalBoxH4 = document.querySelector('.goal-box h4');
            goalBoxH4.classList.remove('text-success', 'text-warning', 'text-danger');
            goalBoxH4.classList.add(goalColor);
            const meal3 = Math.round(targetCalories / 3);
            const meal4 = Math.round(targetCalories / 4);
            document.getElementById('mealPlan').textContent = `แบ่งทาน 3 มื้อ (มื้อละ ≈ ${meal3} kcal) หรือ 4 มื้อ (มื้อละ ≈ ${meal4} kcal)`;
            document.getElementById('result-container').style.display = 'block';
            return true;
        }
        document.addEventListener('DOMContentLoaded', function() {
            if (calculateAll()) {
                const resultBox = document.getElementById('result-container');
                resultBox.classList.add('fade-in-section');
                setTimeout(() => { resultBox.classList.add('is-visible'); }, 100);
            }
        });
        const calcInputs = document.querySelectorAll('#calculator-section .form-control, #calculator-section .form-select');
        calcInputs.forEach(input => { input.addEventListener('change', calculateAll); });
        
        // --- ส่วนของ Modal (Generator) ---
        const exerciseModal = document.getElementById('exerciseModal');
        exerciseModal.addEventListener('show.bs.modal', function (event) {
            const link = event.relatedTarget;
            const name = link.getAttribute('data-name');
            const gifUrl = link.getAttribute('data-gif');
            const modalTitle = exerciseModal.querySelector('.modal-title');
            const modalError = exerciseModal.querySelector('#exerciseModalError');
            modalTitle.textContent = name;
            modalError.textContent = "ไม่พบ GIF สำหรับท่า " + name;
            modalError.style.display = 'block';
        });
    </script>
</body>
</html>

