<?php
// === ⭐️ 1. ต้องเริ่ม SESSION ก่อนเสมอ ===
session_start();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FitLife - สุขภาพที่ดี เริ่มต้นที่นี่</title>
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
        }
        body {
            font-family: 'Roboto', sans-serif;
            scroll-behavior: smooth;
            color: var(--text-color);
            background-color: var(--light-color);
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Oswald', sans-serif;
            color: #ffffff;
            text-transform: uppercase;
        }

        /* Navbar */
        .navbar {
            background-color: var(--dark-color) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }
        .navbar-brand {
            font-family: 'Oswald', sans-serif;
            font-size: 2.5rem; /* <-- ทำให้ใหญ่ขึ้นตามที่คุณต้องการ */
            font-weight: 700;
            color: var(--primary-color) !important;
            text-transform: uppercase;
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

        /* --- ปุ่ม Primary (Global) --- */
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
        }
        .btn-primary:hover {
            background-color: var(--primary-color-darker);
            border-color: var(--primary-color-darker);
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
        }

        /* Carousel (Hero Section) */
        .carousel-item {
            height: 90vh;
            min-height: 500px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }
        .carousel-item::before {
            content: "";
            display: block;
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.6);
        }
        .carousel-caption {
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            bottom: auto;
            width: 80%; 
            text-align: center;
            padding: 20px;
            text-shadow: none; 
            z-index: 10;
        }
        .carousel-caption h1 {
            font-size: 4.5rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
            animation: fadeInDown 1s ease-out forwards;
        }
        .carousel-caption p {
            font-size: 1.5rem;
            font-family: 'Roboto', sans-serif;
            text-transform: none;
            color: #eee;
            margin-bottom: 30px;
            animation: fadeInUp 1s ease-out forwards;
            animation-delay: 0.3s;
        }
        .carousel-caption .btn {
            animation: zoomIn 1s ease-out forwards;
            animation-delay: 0.6s;
        }
        .carousel-indicators [data-bs-target] {
            background-color: var(--primary-color);
            opacity: 0.7;
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }
        .carousel-indicators .active {
            background-color: #fff;
            opacity: 1;
        }
        .carousel-control-prev-icon, .carousel-control-next-icon {
            filter: drop-shadow(0 0 5px rgba(0,0,0,0.7));
        }

        /* Section Titles */
        .section-title {
            font-size: 3rem;
            font-weight: 700;
            margin-top: 60px;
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

        /* About Section */
        #about p {
            font-size: 1.1rem;
            line-height: 1.8;
            max-width: 800px;
            margin: 0 auto;
            color: var(--text-color);
        }
         #about .img-fluid {
            border: 3px solid var(--box-bg);
        }

        /* Courses Section */
        .card {
            border: 1px solid #333;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.4s ease;
            overflow: hidden;
            background-color: var(--box-bg);
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            border-color: var(--primary-color);
        }
        .card-img-top {
            height: 220px;
            object-fit: cover;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            opacity: 0.7;
            transition: transform 0.5s ease, opacity 0.5s ease;
        }
        .card:hover .card-img-top {
            transform: scale(1.05);
            opacity: 1;
        }
        .card-body {
            padding: 25px;
        }
        .card-title {
            font-size: 1.7rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        .card-text {
            font-size: 1rem;
            line-height: 1.6;
            color: var(--text-muted);
        }
        .text-primary {
            color: var(--primary-color) !important;
        }

        /* === ⭐️ 5. CSS สำหรับ Dashboard ที่เพิ่มมาใหม่ === */
        #dashboard .dashboard-card {
            border: 1px solid var(--primary-color);
            background: linear-gradient(145deg, var(--box-bg), #222);
        }
        #dashboard .streak-number {
            font-size: 4.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-top: 10px;
            margin-bottom: 0;
            line-height: 1;
        }
        /* === สิ้นสุด CSS Dashboard === */

        /* Contact Section */
        #contact p {
             color: var(--text-muted);
        }
        #contact form {
             background-color: var(--box-bg);
             border: 1px solid #333;
        }
        #contact .form-label {
            font-weight: 700;
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
            color: var(--text-color);
            margin-bottom: 8px;
        }
        #contact .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #555;
            background-color: #333;
            color: #fff;
            transition: all 0.3s ease;
        }
        #contact .form-control:focus {
            border-color: var(--primary-color);
            background-color: #444;
            box-shadow: 0 0 0 0.25rem rgba(var(--primary-color-rgb), 0.25);
        }
        #contact .form-control::placeholder {
            color: var(--text-muted);
        }

        /* Footer */
        footer {
            background: var(--dark-color);
            color: var(--text-muted);
            padding: 40px 0;
            text-align: center;
            font-size: 0.95rem;
            border-top: 5px solid var(--primary-color);
        }
        footer p {
            margin: 0;
        }
        footer .heart-icon {
            color: #dc3545;
        }

        /* Animations */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
        .fade-in-section {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }
        .fade-in-section.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .carousel-caption h1 {
                font-size: 3rem;
            }
            .carousel-caption p {
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 768px) {
            .carousel-item {
                height: 80vh;
            }
            .carousel-caption {
                text-align: center;
                width: 90%; 
            }
            .carousel-caption h1 {
                font-size: 2.5rem;
            }
            .carousel-caption p {
                font-size: 1rem;
            }
            .carousel-caption .btn {
                font-size: 1rem;
                padding: 10px 25px;
            }
            .section-title {
                font-size: 2rem;
            }
        }
        @media (max-width: 576px) {
            .carousel-item {
                height: 70vh;
            }
            .carousel-caption h1 {
                font-size: 2rem;
            }
            .carousel-caption p {
                font-size: 0.9rem;
            }
        }
        
        /* จัดเรียงโลโก้กับข้อความ */
        .navbar-brand {
            display: flex;
            align-items: center;
        }
        /* กำหนดขนาดโลโก้ */
        .navbar-logo {
            height: 45px; /* <-- ปรับความสูงโลโก้ที่นี่ (ใหญ่ขึ้น) */
            width: auto;
            margin-right: 10px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="image/logo.png" alt=" Logo" class="navbar-logo">
                FITLIFE
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['username'])): ?>
                      
                        <li class="nav-item"><a class="nav-link" href="#courses"><i class="fas fa-dumbbell me-1"></i>สร้างตารงออกกำลังกายของคุณ</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contact"><i class="fas fa-envelope me-1"></i>ติดต่อ</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>ออกจากระบบ</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="#about"><i class="fas fa-info-circle me-1"></i>เกี่ยวกับเรา</a></li>
                        <li class="nav-item"><a class="nav-link" href="#courses"><i class="fas fa-dumbbell me-1"></i>คอร์ส</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contact"><i class="fas fa-envelope me-1"></i>ติดต่อ</a></li>
                        <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt me-1"></i>เข้าสู่ระบบ</a></li>
                    <?php endif; ?>
                </ul>
                </div>
        </div>
    </nav>

    <div id="fitnessCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#fitnessCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#fitnessCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#fitnessCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" style="background-image: url('https://media1.tenor.com/m/Gyi2X-d3keYAAAAd/cable-front-raise.gif');">
                <div class="carousel-caption">
                    <h1>สร้างร่างในฝันของคุณ</h1>
                    <p>ให้เราออกแบบตารางออกกำลังกายเฉพาะคุณ เพื่อผลลัพธ์ที่ยั่งยืน</p>
                    <a href="#contact" class="btn btn-lg btn-primary">เริ่มต้นเลย <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('https://media1.tenor.com/m/sxbft6ZWeK8AAAAd/cable-lateral-raise-single-arm.gif');">
                <div class="carousel-caption">
                    <h1>ยกระดับความแข็งแกร่ง</h1>
                    <p>โปรแกรมฝึกเฉพาะที่ออกแบบเพื่อผลลัพธ์จริง พิชิตทุกเป้าหมายของคุณ</p>
                    <a href="#courses" class="btn btn-lg btn-primary">ดูเพิ่มเติม <i class="fas fa-long-arrow-alt-right ms-2"></i></a>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('https://media1.tenor.com/m/07jam5z1I10AAAAd/light-weight-lifting.gif');">
                <div class="carousel-caption">
                    <h1>พลัง ความมั่นใจ และวินัย</h1>
                    <p>เปลี่ยนตัวเองให้ดีขึ้นทุกวันไปกับเรา เราคือแรงผลักดันของคุณ</p>
                    <a href="#contact" class="btn btn-lg btn-primary">ติดต่อเรา <i class="fas fa-phone-alt ms-2"></i></a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#fitnessCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#fitnessCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>


    <?php 
    if (isset($_SESSION['username'])): 
        // ถ้า user ล็อกอินเข้ามา ให้แสดงส่วนนี้
        $username = htmlspecialchars($_SESSION['username']); // ดึงชื่อมาโชว์
    ?>
    
    <section id="dashboard" class="container mt-5 pt-5 fade-in-section">
        <h2 class="section-title">DASHBOARD ของคุณ, <?php echo $username; ?>!</h2>
        <div class="row mt-5 g-4">
            
            <div class="col-md-4">
                <div class="card h-100 text-center dashboard-card">
                    <div class="card-body">
                        <i class="fas fa-calendar-day fa-3x mb-3 text-primary"></i>
                        <h5 class="card-title">โปรแกรมวันนี้</h5>
                        <p class="card-text">
                            วันนี้คุณมีโปรแกรมฝึก: <strong>Full Body Workout A</strong>
                        </p>
                        <a href="#" class="btn btn-primary mt-3">เริ่มบันทึกการฝึก</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 text-center dashboard-card">
                    <div class="card-body">
                        <i class="fas fa-fire fa-3x mb-3 text-primary"></i>
                        <h5 class="card-title">WORKOUT STREAK</h5>
                        <h1 class="streak-number">5</h1>
                        <p class="card-text" style="font-size: 1.2rem; margin-top: -10px;">วันติดต่อกัน</p>
                        <p class="card-text">เยี่ยมมาก! มาลุยกันต่อ!</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 text-center dashboard-card">
                    <div class="card-body">
                        <i class="fas fa-chart-line fa-3x mb-3 text-primary"></i>
                        <h5 class="card-title">สถิติล่าสุด</h5>
                        <p class="card-text">
                            น้ำหนักตัวล่าสุด: <strong>75.2 kg</strong><br>
                            (บันทึกเมื่อ 2 วันก่อน)
                        </p>
                        <a href="#" class="btn btn-primary mt-3">ดูกราฟพัฒนาการ</a>
                    </div>
                </div>
            </div>

        </div>
    </section>
    
    <?php 
    endif; 
    // สิ้นสุด IF ตรวจสอบการล็อกอิน
    ?>
    <section id="about" class="container mt-5 pt-5 fade-in-section">
        <h2 class="section-title">เกี่ยวกับเรา</h2>
        <p class="text-center mt-4">
            FitLife เป็นฟิตเนสครบวงจรที่มุ่งมั่นนำเสนอประสบการณ์การออกกำลังกายที่ดีที่สุด ด้วยทีมเทรนเนอร์มืออาชีพมากประสบการณ์และอุปกรณ์ที่ทันสมัย เราพร้อมเป็นส่วนหนึ่งในการเดินทางสู่สุขภาพที่ดีและรูปร่างในฝันของคุณอย่างปลอดภัยและมีประสิทธิภาพ
        </p>
        <div class="text-center mt-4">
            <img src="image/logo.png.jpg" class="img-fluid rounded shadow" alt="About FitLife" style="max-height: 400px; object-fit: cover;">
        </div>
    </section>

    <section id="courses" class="container mt-5 pt-5 fade-in-section">
        <h2 class="section-title">คอร์สยอดนิยม</h2>
        <div class="row mt-5 g-4">
            <div class="col-md-4">
                <div class="card h-100 text-center">
                    <img src="https://images.unsplash.com/photo-1594737625785-c868f995894e?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Weight Training">
                    <div class="card-body">
                        <i class="fas fa-weight-hanging fa-3x mb-3 text-primary"></i>
                        <h5 class="card-title">Weight Training</h5>
                        <p class="card-text">
                            พัฒนาความแข็งแรงและสร้างกล้ามเนื้อ ด้วยโปรแกรมเวทเทรนนิ่งที่ออกแบบมาเพื่อคุณโดยเฉพาะ โดยเทรนเนอร์ผู้เชี่ยวชาญ
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center">
                    <img src="https://images.unsplash.com/photo-1579758629934-0953dff6a334?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Cardio Burn">
                    <div class="card-body">
                        <i class="fas fa-running fa-3x mb-3 text-primary"></i>
                        <h5 class="card-title">Cardio Burn</h5>
                        <p class="card-text">
                            เบิร์นไขมันอย่างมีประสิทธิภาพและเพิ่มความทนทานของร่างกายกับคลาสคาร์ดิโอสุดเร้าใจ ที่จะทำให้คุณสนุกทุกครั้งที่ออกกำลังกาย
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center">
                    <img src="https://images.unsplash.com/photo-1616279969853-1d0af7e4b31d?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Yoga Balance">
                    <div class="card-body">
                        <i class="fas fa-leaf fa-3x mb-3 text-primary"></i>
                        <h5 class="card-title">Yoga Balance</h5>
                        <p class="card-text">
                            ค้นพบความสงบและเพิ่มความยืดหยุ่นของร่างกาย พร้อมสร้างสมดุลระหว่างร่างกายและจิตใจด้วยคลาสโยคะที่หลากหลาย
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="container mt-5 mb-5 pt-5 fade-in-section">
        <h2 class="section-title">ติดต่อเรา</h2>
        <p class="text-center mb-4">
            มีคำถามหรือต้องการปรึกษา? กรอกแบบฟอร์มด้านล่าง เราจะติดต่อกลับโดยเร็วที่สุด
        </p>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form class="p-4 rounded shadow-lg" method="post" action="send_contact.php">
                    <div class="mb-3">
                        <label for="nameInput" class="form-label">ชื่อของคุณ</label>
                        <input type="text" name="name" class="form-control" id="nameInput" placeholder="กรอกชื่อของคุณ" required>
                    </div>
                    <div class="mb-3">
                        <label for="emailInput" class="form-label">อีเมล</label>
                        <input type="email" name="email" class="form-control" id="emailInput" placeholder="กรอกอีเมลของคุณ" required>
                    </div>
                    <div class="mb-3">
                        <label for="messageTextarea" class="form-label">ข้อความ</label>
                        <textarea name="message" class="form-control" id="messageTextarea" rows="5" placeholder="พิมพ์ข้อความหรือคำถามของคุณที่นี่" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3"><i class="fas fa-paper-plane me-2"></i>ส่งข้อความ</button>
                </form>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2025 FitLife | พัฒนาด้วย <i class="fas fa-heart heart-icon"></i> โดย ทีมลูกพี่ 💪</p>
            <div class="social-icons mt-3">
                <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white"><i class="fab fa-line"></i></a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // (JavaScript ทั้งหมดเหมือนเดิม)
        function isInViewport(element) {
            const rect = element.getBoundingClientRect();
            return (
                rect.top >= 0 &&
                rect.left >= 0 &&
                rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
                rect.right <= (window.innerWidth || document.documentElement.clientWidth)
            );
        }
        function animateSections() {
            const sections = document.querySelectorAll('.fade-in-section');
            sections.forEach(section => {
                if (isInViewport(section)) {
                    section.classList.add('is-visible');
                }
            });
        }
        window.addEventListener('scroll', animateSections);
        window.addEventListener('load', animateSections);
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>