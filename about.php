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
                    <a href="about.php" class="nav-item nav-link active">درباره ما</a>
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


    




      <!-- Service Start -->
    <div class="container-fluid service py-5">
        <div class="container py-5">
            <div class="mx-auto text-center wow fadeIn" data-wow-delay="0.1s" style="max-width: 700px;">
                <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius">خدمات ما</h4>
                <h1 class="mb-5 display-3">دوره‌های علوم + خدمات هوشمند برای یادگیری بهتر</h1>
            </div>
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeIn" data-wow-delay="0.1s">
                    <div class="text-center border-primary border bg-white service-item">
                        <div class="service-content d-flex align-items-center justify-content-center p-4">
                            <div class="service-content-inner">
                                <div class="p-4"><i class="fas fa-flask fa-6x text-primary"></i></div>
                                <a href="service.html" class="h4">دوره‌های علوم تجربی</a>
                                <p class="my-3">دوره‌های عملی شیمی، فیزیک، زیست‌شناسی و علوم زمین با آزمایش‌های واقعی و پروژه‌محور برای کودکان و نوجوانان</p>
                                <a href="service.html" class="btn btn-primary text-white px-4 py-2 my-2 btn-border-radius">جزئیات بیشتر</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeIn" data-wow-delay="0.3s">
                    <div class="text-center border-primary border bg-white service-item">
                        <div class="service-content d-flex align-items-center justify-content-center p-4">
                            <div class="service-content-inner">
                                <div class="p-4"><i class="fas fa-vial fa-6x text-primary"></i></div>
                                <a href="#" class="h4">شبیه سازی آزمایشگاه آنلاین</a>
                                <p class="my-3">می‌توانید با ورود به دوره، شبیه‌سازی آزمایش‌های علمی را به طور مجازی در اختیار داشته باشید</p>
                                <a href="#" class="btn btn-primary text-white px-4 py-2 my-2 btn-border-radius">جزئیات بیشتر</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeIn" data-wow-delay="0.5s">
                    <div class="text-center border-primary border bg-white service-item">
                        <div class="service-content d-flex align-items-center justify-content-center p-4">
                            <div class="service-content-inner">
                                <div class="p-4"><i class="fas fa-robot fa-6x text-primary"></i></div>
                                <a href="#" class="h4">دستیار هوش مصنوعی شخصی</a>
                                <p class="my-3">هوش مصنوعی آموزشی که ۲۴ ساعته پاسخگوی سوالات کودک شماست، توضیح ساده می‌دهد و تمرین پیشنهاد می‌کند</p>
                                <a href="#" class="btn btn-primary text-white px-4 py-2 my-2 btn-border-radius">جزئیات بیشتر</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeIn" data-wow-delay="0.7s">
                    <div class="text-center border-primary border bg-white service-item">
                        <div class="service-content d-flex align-items-center justify-content-center p-4">
                            <div class="service-content-inner">
                                <div class="p-4"><i class="fas fa-clipboard-list fa-6x text-primary"></i></div>
                                <a href="#" class="h4">تست‌های رایگان + ساده‌سازی مطالب</a>
                                <p class="my-3">تست‌های آنلاین رایگان، خلاصه‌های تصویری، ویدئوهای کوتاه و توضیح ساده مطالب پیچیده درسی</p>
                                <a href="#" class="btn btn-primary text-white px-4 py-2 my-2 btn-border-radius">جزئیات بیشتر</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


   <!-- About Start -->
    <div class="container-fluid py-5 about bg-light">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5 wow fadeIn" data-wow-delay="0.1s">
                    <div class="video border">
                        <button type="button" class="btn btn-play" data-bs-toggle="modal" data-src="https://www.youtube.com/embed/GkBWcJBxSMs" data-bs-target="#videoModal">
                            <span></span>
                        </button>
                    </div>
                </div>
                <div class="col-lg-7 wow fadeIn" data-wow-delay="0.3s">
                    <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius">درباره ما</h4>
                    <h1 class="text-dark mb-4 display-5">ما علم را به شیوه‌ای هوشمندانه و جذاب آموزش می‌دهیم تا آینده درخشان‌تری برای کودکان بسازیم</h1>
                    <p class="text-dark mb-4">
                        علوم آموز جایی است که کودکان با هیجان و کنجکاوی، دنیای شگفت‌انگیز علم را کشف می‌کنند. ما با دوره‌های عملی، آزمایش‌های ساده و ایمن، و آموزش‌های مبتنی بر تجربه، به بچه‌ها کمک می‌کنیم تا مفاهیم شیمی، فیزیک، زیست‌شناسی و علوم زمین را به بهترین شکل یاد بگیرند.
                    </p>
                    <div class="row mb-4">
                        <div class="col-lg-6">
                            <h6 class="mb-3"><i class="fas fa-check-circle me-2"></i>آزمایش‌های عملی و جذاب</h6>
                            <h6 class="mb-3"><i class="fas fa-check-circle me-2 text-primary"></i>دوره‌های متناسب با سن کودکان</h6>
                            <h6 class="mb-3"><i class="fas fa-check-circle me-2 text-secondary"></i>آموزش مبتنی بر پروژه و کشف</h6>
                        </div>
                        <div class="col-lg-6">
                            <h6 class="mb-3"><i class="fas fa-check-circle me-2"></i>محیط امن و دوستانه</h6>
                            <h6 class="mb-3"><i class="fas fa-check-circle me-2 text-primary"></i>مدرس‌های متخصص و باانگیزه</h6>
                            <h6><i class="fas fa-check-circle me-2 text-secondary"></i>ترویج تفکر علمی و خلاقیت</h6>
                        </div>
                    </div>
                    <a href="about.php" class="btn btn-primary px-5 py-3 btn-border-radius">جزئیات بیشتر</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->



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