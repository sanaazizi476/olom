<?php
session_start();

require_once __DIR__ . '/config/connection.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userRole   = $isLoggedIn ? strtolower($_SESSION['role'] ?? '') : '';
$userName   = $isLoggedIn ? htmlspecialchars($_SESSION['first_name'] ?? 'کاربر') : '';
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl"></html>

    <head>
        <meta charset="utf-8">
        <title>علوم آموز - آموزش جذاب علوم برای کودکان</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Montserrat:wght@200;400;600&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="lib/animate/animate.min.css" rel="stylesheet">
        <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">

        

    </head>

    <body>

        <!-- Spinner Start -->
        <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
            <div class="spinner-grow text-primary" role="status"></div>
        </div>
        <!-- Spinner End -->


       <!-- Navbar Start -->
    <div class="container px-0">
        <nav class="navbar navbar-light navbar-expand-xl py-3">
            <a href="index.php" class="navbar-brand">
                <h1 class="text-primary display-6">علوم <span class="text-secondary">آموز</span></h1>
            </a>

            <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars text-primary"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-auto">
                    <a href="index.php" class="nav-item nav-link ">خانه</a>
                    <a href="about.php" class="nav-item nav-link active">پادکستا</a>
                    <a href="service.html" class="nav-item nav-link">دوره ها</a>
                    <a href="program.html" class="nav-item nav-link">پادکست ها</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">صفحه ها</a>
                        <div class="dropdown-menu m-0 bg-secondary rounded-0">
                            <a href="blog.html" class="dropdown-item">بلاگ ما</a>
                            <a href="testimonial.html" class="dropdown-item">نظرات کاربران</a>
                            <a href="404.html" class="dropdown-item">404</a>
                        </div>
                    </div>
                    <a href="contact_us .php" class="nav-item nav-link">تماس با ما</a>
                </div>

                <!-- بخش راست: شرطی کردن دکمه‌ها -->
                <div class="d-flex align-items-center ms-4">
                    <!-- آیکون تلفن -->
                    <div id="phone-tada" class="d-flex align-items-center justify-content-center me-4">
                        <a href="" class="position-relative wow tada" data-wow-delay=".9s">
                            <i class="fa fa-phone-alt text-primary fa-2x"></i>
                            <div class="position-absolute" style="top: -7px; left: 20px;">
                                <span><i class="fa fa-comment-dots text-secondary"></i></span>
                            </div>
                        </a>
                    </div>

                    <!-- دکمه جستجو -->
                    <button class="btn-search btn btn-primary btn-md-square rounded-circle me-3" 
                            data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="fas fa-search text-white"></i>
                    </button>

                    <?php if ($isLoggedIn): ?>
                        <!-- کاربر لاگین کرده -->
                        <div class="d-flex align-items-center gap-3">
                            <span class="user-welcome">خوش آمدی <?php echo $userName; ?>!</span>
                            <a href="<?php echo ($userRole === 'student') ? 'student_dashboard.php' : (($userRole === 'teacher') ? 'teacher_dashboard.php' : 'admin_dashboard.php'); ?>" class="btn btn-outline-primary px-4 py-2">
                                داشبورد من
                            </a>
                            <a href="logout.php" class="btn btn-outline-danger px-4 py-2">خروج</a>
                        </div>
                    <?php else: ?>
                        <!-- کاربر مهمان -->
                        <a href="login.php" class="btn btn-outline-primary me-2 px-4 py-2">ورود</a>
                        <a href="register.php" class="btn btn-primary px-4 py-2">ثبت‌نام</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->


      <!-- Modal Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">دنبالی چی میگردی؟</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center">
                    <div class="input-group w-75 mx-auto d-flex">
                        <input type="search" class="form-control p-3" placeholder="کلمات کلیدی..." aria-describedby="search-icon-1">
                        <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Search End -->
        
        <!-- Page Header Start -->
        <div class="container-fluid page-header py-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container text-center py-5">
                <h1 class="display-2 text-white mb-4">درباره ما</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="#">خانه</a></li>

                        <li class="breadcrumb-item"><a href="#">صفحه های دیگر</a></li>
                        <li class="breadcrumb-item text-white" aria-current="page">درباره ما</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Header End -->

 
    <main class="container">
      <section class="player-card">
        <img src="https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=800&q=80" alt="Podcast Cover" class="cover" />

        <div class="player-info">
          <h2 id="track-title">Track 1</h2>
          <p id="track-desc">فایل صوتی آماده پخش است</p>
        </div>

        <audio id="audio-player" controls>
          <source id="audio-source" src="img/TechnoPodcast_NikolaTesla5.mp3" type="audio/mpeg" />
          مرورگر شما از audio پشتیبانی نمی‌کند.
        </audio>

        <div class="buttons">
          <button onclick="loadTrack('audio/track1.mp3', 'Track 1', 'اولین آهنگ')">اپزود 1</button>
          <button onclick="loadTrack('audio/track2.mp3', 'Track 2', 'آهنگ دوم')">اپیزود 2</button>
          <button onclick="loadTrack('audio/track3.mp3', 'Track 3', 'آهنگ سوم')">اپیزود3</button>
        </div>
      </section>
    </main>
  </div>

  <script src="script.js"></script>
</body>
</html>




<style>
* {
  box-sizing: border-box;
}

body {
  margin: 0;
  font-family: Tahoma, Arial, sans-serif;
  background: linear-gradient(135deg, #ffd6e8, #ffc0cb, #ffeff5);
  color: #4a2140;
}

.page {
  min-height: 100vh;
}

.hero {
  text-align: center;
  padding: 50px 20px;
  background: rgba(255, 255, 255, 0.35);
  backdrop-filter: blur(10px);
  border-bottom: 2px solid rgba(255, 105, 180, 0.2);
}

.hero h1 {
  margin: 0;
  font-size: 3rem;
  color: #d63384;
}

.hero p {
  margin-top: 10px;
  font-size: 1.1rem;
}

.container {
  width: min(900px, 92%);
  margin: 30px auto;
}

.player-card {
  background: rgba(255, 255, 255, 0.75);
  border-radius: 24px;
  padding: 25px;
  box-shadow: 0 10px 30px rgba(214, 51, 132, 0.15);
  text-align: center;
}

.cover {
  width: 100%;
  max-width: 400px;
  border-radius: 20px;
  display: block;
  margin: 0 auto 20px;
}

.player-info h2 {
  margin: 10px 0 5px;
  color: #c2185b;
}

.player-info p {
  margin: 0 0 20px;
  color: #6d3b5a;
}

audio {
  width: 100%;
  margin-top: 10px;
}

.buttons {
  margin-top: 20px;
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
  justify-content: center;
}

button {
  border: none;
  background: linear-gradient(135deg, #ff4da6, #ff85c1);
  color: white;
  padding: 12px 18px;
  border-radius: 999px;
  cursor: pointer;
  font-size: 15px;
  box-shadow: 0 6px 14px rgba(255, 77, 166, 0.3);
  transition: 0.25s ease;
}

button:hover {
  transform: translateY(-2px);
  opacity: 0.95;
}

</style>

<script>
   const audioPlayer = document.getElementById("audio-player");
const audioSource = document.getElementById("audio-source");
const trackTitle = document.getElementById("track-title");
const trackDesc = document.getElementById("track-desc");

function loadTrack(src, title, desc) {
  audioSource.src = src;
  audioPlayer.load();   // فایل جدید را بارگذاری می‌کند
  audioPlayer.play();   // خودکار پخش می‌کند
  trackTitle.textContent = title;
  trackDesc.textContent = desc;
}

</script>










    <!-- Footer Start -->
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="footer-item">
                        <h2 class="fw-bold mb-3"><span class="text-primary mb-0">علوم </span><span class="text-secondary">آموز</span></h2>
                        <p class="mb-4">پلتفرم آموزش علوم کودکان با شبیه‌ساز آزمایشگاه آنلاین، دستیار هوش مصنوعی اختصاصی و دوره‌های رایگان فیزیک، شیمی و زیست‌شناسی. یادگیری ایمن، جذاب و هوشمند برای بچه‌ها!</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="footer-item">
                        <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius">ویژگی‌های کلیدی سایت</h4>
                        <div class="d-flex flex-column align-items-start">
                            <a href="#" class="text-body mb-3"><i class="fa fa-check-circle text-primary me-2"></i> تمام دوره‌ها کاملاً رایگان و بدون محدودیت</a>
                            <a href="#" class="text-body mb-3"><i class="fa fa-check-circle text-primary me-2"></i> شبیه‌ساز آزمایشگاه آنلاین پیشرفته و ایمن</a>
                            <a href="#" class="text-body mb-3"><i class="fa fa-check-circle text-primary me-2"></i> دستیار هوش مصنوعی اختصاصی ۲۴ ساعته برای هر کودک</a>
                            <a href="#" class="text-body mb-3"><i class="fa fa-check-circle text-primary me-2"></i> یادگیری شخصی‌سازی‌شده بر اساس سطح و علاقه کودک</a>
                            <a href="#" class="text-body mb-3"><i class="fa fa-check-circle text-primary me-2"></i> آموزش تعاملی فیزیک، شیمی و زیست با آزمایش‌های مجازی</a>
                            <a href="#" class="text-body mb-3"><i class="fa fa-check-circle text-primary me-2"></i> مناسب کودکان ۷ تا ۱۲ سال با محتوای فارسی جذاب</a>
                            <a href="#" class="text-body mb-3"><i class="fa fa-check-circle text-primary me-2"></i> پشتیبانی فوری و پاسخ به سوالات توسط AI هوشمند</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="footer-item">
                        <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius">تماس با ما</h4>
                        <div class="d-flex flex-column align-items-start">
                            <a href="" class="text-body mb-4"><i class="fa fa-map-marker-alt text-primary me-2"></i> آموزش آنلاین - در دسترس از سراسر ایران</a>
                            <a href="" class="text-body mb-4"><i class="fa fa-envelope text-primary me-2"></i> info@olomamooz.ir</a>
                            <a href="" class="text-body mb-4"><i class="fa fa-phone-alt text-primary me-2"></i> ۰۹۱۲-XXX-XXXX</a>
                            <a href="" class="text-body mb-4"><i class="fa fa-clock text-primary me-2"></i> پشتیبانی ۷ روز هفته، ۹ صبح تا ۹ شب</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="footer-item">
                        <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius">گالری</h4>
                        <div class="row g-3">
                            <div class="col-4">
                                <div class="footer-galary-img rounded-circle border border-primary">
                                    <img src="https://images.pexels.com/photos/256417/pexels-photo-256417.jpeg?auto=compress&cs=tinysrgb&w=400" class="img-fluid rounded-circle p-2" alt="آزمایشگاه مجازی">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="footer-galary-img rounded-circle border border-primary">
                                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=400&q=80" class="img-fluid rounded-circle p-2" alt="هوش مصنوعی آموزشی">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="footer-galary-img rounded-circle border border-primary">
                                    <img src="https://images.pexels.com/photos/356040/pexels-photo-356040.jpeg?auto=compress&cs=tinysrgb&w=400" class="img-fluid rounded-circle p-2" alt="کودکان در حال یادگیری">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="footer-galary-img rounded-circle border border-primary">
                                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=400&q=80" class="img-fluid rounded-circle p-2" alt="شبیه‌ساز شیمی">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="footer-galary-img rounded-circle border border-primary">
                                    <img src="https://images.pexels.com/photos/356036/pexels-photo-356036.jpeg?auto=compress&cs=tinysrgb&w=400" class="img-fluid rounded-circle p-2" alt="فیزیک تعاملی">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="footer-galary-img rounded-circle border border-primary">
                                    <img src="https://images.unsplash.com/photo-1581092160560-1c1e428e9d65?auto=format&fit=crop&w=400&q=80" class="img-fluid rounded-circle p-2" alt="زیست‌شناسی مجازی">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-light"><a href="#"><i class="fas fa-copyright text-light me-2"></i>علوم آموز</a></span>
                </div>
                <div class="col-md-6 my-auto text-center text-md-end text-white">
                    تمام حقوق محفوظ است © ۱۴۰۴
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>