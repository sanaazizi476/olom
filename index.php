<?php
session_start();

require_once __DIR__ . '/config/connection.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userRole   = $isLoggedIn ? strtolower($_SESSION['role'] ?? '') : '';
$userName   = $isLoggedIn ? htmlspecialchars($_SESSION['first_name'] ?? 'کاربر') : '';
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>علوم آموز - آموزش جذاب علوم برای کودکان</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50 d-flex align-items-center justify-content-center">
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
                    <a href="index.php" class="nav-item nav-link active">خانه</a>
                    <a href="about.php" class="nav-item nav-link">درباره ما</a>
                    <a href="service.html" class="nav-item nav-link">دوره ها</a>
                    <a href="podcast.php" class="nav-item nav-link">پادکست ها</a>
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

    <!-- Hero Start -->
    <div class="container-fluid py-5 hero-header wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-7 col-md-12">
                    <h1 class="mb-3 text-primary">ما علم رو جذاب می‌کنیم</h1>
                    <h1 class="mb-5 display-1 text-white">بهترین دوره‌های علوم تجربی برای کودکان کنجکاو</h1>
                    <a href="service.html" class="btn btn-primary px-4 py-3 px-md-5 me-4 btn-border-radius">شروع یادگیری</a>
                    <a href="about.html" class="btn btn-primary px-4 py-3 px-md-5 btn-border-radius">بیشتر بدانید</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->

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
                    <a href="about.html" class="btn btn-primary px-5 py-3 btn-border-radius">جزئیات بیشتر</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Modal Video -->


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

    <!-- Programs Start -->
    <div class="container-fluid program py-5">
        <div class="container py-5">
            <div class="mx-auto text-center wow fadeIn" data-wow-delay="0.1s" style="max-width: 700px;">
                <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius">برنامه‌های ما</h4>
                <h1 class="mb-5 display-3">ما برنامه‌های ویژه علوم برای دانش آموزان داریم</h1>
            </div>
            <div class="row g-5 justify-content-center">
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeIn" data-wow-delay="0.1s">
                    <div class="program-item rounded">
                        <div class="program-img position-relative">
                            <div class="overflow-hidden img-border-radius">
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSYi9GtWvu4MqHpFM4J5ETcWVQu3CtJbzKfiw&s" class="img-fluid w-100" alt="دوره فیزیک کودکان">
                            </div>
                            <div class="px-4 py-2 bg-primary text-white program-rate">رایگان</div>
                        </div>
                        <div class="program-text bg-white px-4 pb-3">
                            <div class="program-text-inner">
                                <a href="#" class="h4">فیزیک برای کودکان</a>
                                <p class="mt-3 mb-0">کشف حرکت، انرژی، نیروها، الکتریسیته و آزمایش‌های شگفت‌انگیز به روشی جذاب و سرگرم‌کننده.</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between px-4 py-2 bg-primary rounded-bottom">
                            <small class="text-white"><i class="fas fa-wheelchair me-1"></i> ۳۰ ظرفیت</small>
                            <small class="text-white"><i class="fas fa-book me-1"></i> ۱۱ جلسه</small>
                            <small class="text-white"><i class="fas fa-clock me-1"></i> ۶۰ ساعت</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeIn" data-wow-delay="0.3s">
                    <div class="program-item rounded position-relative">
                        <div class="program-img position-relative">
                            <div class="overflow-hidden img-border-radius">
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSXFuGyhYBHnrVmcqa3AjJV8imoFJbT_vRrIw&s" class="img-fluid w-100" alt="دوره زیست‌شناسی کودکان">
                            </div>
                            <div class="px-4 py-2 bg-primary text-white program-rate">رایگان</div>
                        </div>
                        <div class="program-text bg-white px-4 pb-3">
                            <div class="program-text-inner">
                                <a href="biology-course.html" class="h4 stretched-link">زیست‌شناسی برای کودکان</a>
                                <p class="mt-3 mb-0">کاوش گیاهان، جانوران، بدن انسان، سلول‌ها و فرایندهای زندگی با فعالیت‌های هیجان‌انگیز.</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between px-4 py-2 bg-primary rounded-bottom">
                            <small class="text-white"><i class="fas fa-wheelchair me-1"></i> ۳۰ ظرفیت</small>
                            <small class="text-white"><i class="fas fa-book me-1"></i> ۱۱ جلسه</small>
                            <small class="text-white"><i class="fas fa-clock me-1"></i> ۶۰ ساعت</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeIn" data-wow-delay="0.5s">
                    <div class="program-item rounded">
                        <div class="program-img position-relative">
                            <div class="overflow-hidden img-border-radius">
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRSlqKoY2x9VxVUFI4zZXmKloXKT_wo1ZaktQ&s" class="img-fluid w-100" alt="دوره شیمی کودکان">
                            </div>
                            <div class="px-4 py-2 bg-primary text-white program-rate">رایگان</div>
                        </div>
                        <div class="program-text bg-white px-4 pb-3">
                            <div class="program-text-inner">
                                <a href="#" class="h4">شیمی برای کودکان</a>
                                <p class="mt-3 mb-0">یادگیری درباره ماده، واکنش‌ها، عناصر، اسیدها و بازها از طریق آزمایش‌های ایمن و رنگارنگ.</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between px-4 py-2 bg-primary rounded-bottom">
                            <small class="text-white"><i class="fas fa-wheelchair me-1"></i> ۳۰ ظرفیت</small>
                            <small class="text-white"><i class="fas fa-book me-1"></i> ۱۱ جلسه</small>
                            <small class="text-white"><i class="fas fa-clock me-1"></i> ۶۰ ساعت</small>
                        </div>
                    </div>
                </div>

                <div class="d-inline-block text-center wow fadeIn" data-wow-delay="0.1s">
                    <a href="service.html" class="btn btn-primary px-5 py-3 text-white btn-border-radius">مشاهده همه دوره‌ها</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Programs End -->

    <!-- Events Start -->
    <div class="container-fluid events py-5 bg-light">
        <div class="container py-5">
            <div class="mx-auto text-center wow fadeIn" data-wow-delay="0.1s" style="max-width: 700px;">
                <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius">رویدادهای ما</h4>
                <h1 class="mb-5 display-3">رویدادهای آینده ما</h1>
            </div>
            <div class="row g-5 justify-content-center">
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeIn" data-wow-delay="0.1s">
                    <div class="events-item bg-primary rounded">
                        <div class="events-inner position-relative">
                            <div class="events-img overflow-hidden rounded-circle position-relative">
                                <img src="img/InShot_20260525_200421782.jpg" class="img-fluid w-100 rounded-circle" alt="کارگاه فیزیک کودکان">
                                <div class="event-overlay">
                                    <a href="img/InShot_20260525_200421782.jpg" data-lightbox="event-1"><i class="fas fa-search-plus text-white fa-2x"></i></a>
                                </div>
                            </div>
                            <div class="px-4 py-2 bg-secondary text-white text-center events-rate">۲۰ بهمن</div>
                            <div class="d-flex justify-content-between px-4 py-2 bg-secondary">
                                <small class="text-white"><i class="fas fa-calendar me-1 text-primary"></i> ۱۰:۰۰ صبح - ۱۲:۰۰ ظهر</small>
                                <small class="text-white"><i class="fas fa-map-marker-alt me-1 text-primary"></i> آنلاین / مجازی</small>
                            </div>
                        </div>
                        <div class="events-text p-4 border border-primary bg-white border-top-0 rounded-bottom">
                            <a href="#" class="h4">کارگاه فیزیک تعاملی با هوش مصنوعی</a>
                            <p class="mb-0 mt-3">تجربه آزمایش‌های فیزیک (حرکت، نیرو، انرژی) با شبیه‌ساز آنلاین و دستیار هوش مصنوعی اختصاصی. مناسب کودکان علاقه‌مند به کشف دنیای علم به صورت زنده و جذاب.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeIn" data-wow-delay="0.3s">
                    <div class="events-item bg-primary rounded">
                        <div class="events-inner position-relative">
                            <div class="events-img overflow-hidden rounded-circle position-relative">
                                <img src="img/InShot_20260525_200314097.jpg" class="img-fluid w-100 rounded-circle" alt="کارگاه زیست‌شناسی کودکان">
                                <div class="event-overlay">
                                    <a href="img/InShot_20260525_200314097.jpg" data-lightbox="event-2"><i class="fas fa-search-plus text-white fa-2x"></i></a>
                                </div>
                            </div>
                            <div class="px-4 py-2 bg-secondary text-white text-center events-rate">۲۱ بهمن</div>
                            <div class="d-flex justify-content-between px-4 py-2 bg-secondary">
                                <small class="text-white"><i class="fas fa-calendar me-1 text-primary"></i> ۱۰:۰۰ صبح - ۱۲:۰۰ ظهر</small>
                                <small class="text-white"><i class="fas fa-map-marker-alt me-1 text-primary"></i> آنلاین / مجازی</small>
                            </div>
                        </div>
                        <div class="events-text p-4 border border-primary bg-white border-top-0 rounded-bottom">
                            <a href="#" class="h4">کارگاه زیست‌شناسی و بدن انسان</a>
                            <p class="mb-0 mt-3">کاوش سلول‌ها، گیاهان و سیستم‌های بدن انسان با کمک شبیه‌ساز آزمایشگاه آنلاین و راهنمایی هوش مصنوعی شخصی. یادگیری زنده و بدون نیاز به تجهیزات واقعی.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeIn" data-wow-delay="0.5s">
                    <div class="events-item bg-primary rounded">
                        <div class="events-inner position-relative">
                            <div class="events-img overflow-hidden rounded-circle position-relative">
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjV7W63b92xmMOeKEThkuiZe0Wbgo6AnbPow&s" class="img-fluid w-100 rounded-circle" alt="کارگاه شیمی کودکان">
                                <div class="event-overlay">
                                    <a href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjV7W63b92xmMOeKEThkuiZe0Wbgo6AnbPow&s" data-lightbox="event-3"><i class="fas fa-search-plus text-white fa-2x"></i></a>
                                </div>
                            </div>
                            <div class="px-4 py-2 bg-secondary text-white text-center events-rate">۲۲ بهمن</div>
                            <div class="d-flex justify-content-between px-4 py-2 bg-secondary">
                                <small class="text-white"><i class="fas fa-calendar me-1 text-primary"></i> ۱۰:۰۰ صبح - ۱۲:۰۰ ظهر</small>
                                <small class="text-white"><i class="fas fa-map-marker-alt me-1 text-primary"></i> آنلاین / مجازی</small>
                            </div>
                        </div>
                        <div class="events-text p-4 border border-primary bg-white border-top-0 rounded-bottom">
                            <a href="#" class="h4">کارگاه شیمی رنگارنگ و واکنش‌ها</a>
                            <p class="mb-0 mt-3">آزمایش‌های شیمیایی ایمن و هیجان‌انگیز (واکنش‌ها، عناصر، اسید و باز) با شبیه‌ساز مجازی پیشرفته و پشتیبانی هوش مصنوعی اختصاصی. علم شیمی را به شیوه‌ای سرگرم‌کننده کشف کنید.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Events End -->

    <!-- Blog Start -->
    <div class="container-fluid blog py-5">
        <div class="container py-5">
            <div class="mx-auto text-center wow fadeIn" data-wow-delay="0.1s" style="max-width: 600px;">
                <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius">اخبار و مقالات</h4>
                <h1 class="mb-5 display-3">آخرین اخبار و مقالات ما را بخوانید</h1>
            </div>
            <div class="row g-5 justify-content-center">
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeIn" data-wow-delay="0.1s">
                    <div class="blog-item rounded-bottom">
                        <div class="blog-img overflow-hidden position-relative img-border-radius">
                            <img src="img/InShot_20260525_202957542.jpg" class="img-fluid w-100" alt="اهمیت آزمایش‌های مجازی در آموزش علوم">
                        </div>
                        <div class="d-flex justify-content-between px-4 py-3 bg-light border-bottom border-primary blog-date-comments">
                            <small class="text-dark"><i class="fas fa-calendar me-1 text-dark"></i> ۱۵ بهمن ۱۴۰۴</small>
                            <small class="text-dark"><i class="fas fa-comment-alt me-1 text-dark"></i> نظرات (۱۲)</small>
                        </div>
                        <div class="px-4 pb-4 bg-light rounded-bottom">
                            <div class="blog-text-inner">
                                <a href="#" class="h4">چرا آزمایشگاه مجازی بهترین راه یادگیری علوم برای کودکان است؟</a>
                                <p class="mt-3 mb-4">در این مقاله توضیح می‌دهیم که چگونه شبیه‌سازهای آزمایشگاه آنلاین همراه با هوش مصنوعی اختصاصی، یادگیری فیزیک، شیمی و زیست‌شناسی را ایمن، جذاب و عمیق‌تر می‌کنند؛ بدون نیاز به تجهیزات گران یا نگرانی از خطرات آزمایشگاهی.</p>
                            </div>
                            <div class="text-center">
                                <a href="#" class="btn btn-primary text-white px-4 py-2 mb-3 btn-border-radius">مشاهده جزئیات</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeIn" data-wow-delay="0.3s">
                    <div class="blog-item rounded-bottom">
                        <div class="blog-img overflow-hidden position-relative img-border-radius">
                            <img src="img/image.png (1).jpeg" class="img-fluid w-100" alt="نقش هوش مصنوعی در آموزش کودکان">
                        </div>
                        <div class="d-flex justify-content-between px-4 py-3 bg-light border-bottom border-primary blog-date-comments">
                            <small class="text-dark"><i class="fas fa-calendar me-1 text-dark"></i> ۱۰ بهمن ۱۴۰۴</small>
                            <small class="text-dark"><i class="fas fa-comment-alt me-1 text-dark"></i> نظرات (۸)</small>
                        </div>
                        <div class="px-4 pb-4 bg-light rounded-bottom">
                            <div class="blog-text-inner">
                                <a href="#" class="h4">دستیار هوش مصنوعی اختصاصی؛ معلم ۲۴ ساعته علوم برای کودکان</a>
                                <p class="mt-3 mb-4">معرفی نحوه کارکرد دستیار هوش مصنوعی شخصی در دوره‌های علوم ما؛ چطور سوال‌های بچه‌ها را فوری جواب می‌دهد، آزمایش‌ها را توضیح می‌دهد و یادگیری را شخصی‌سازی می‌کند.</p>
                            </div>
                            <div class="text-center">
                                <a href="#" class="btn btn-primary text-white px-4 py-2 mb-3 btn-border-radius">مشاهده جزئیات</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeIn" data-wow-delay="0.5s">
                    <div class="blog-item rounded-bottom">
                        <div class="blog-img overflow-hidden position-relative img-border-radius">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTHEMpajSAQUGG2svZU8FWawg8im10aMosQvQ&s" class="img-fluid w-100" alt="آموزش شیمی بدون خطر برای کودکان">
                        </div>
                        <div class="d-flex justify-content-between px-4 py-3 bg-light border-bottom border-primary blog-date-comments">
                            <small class="text-dark"><i class="fas fa-calendar me-1 text-dark"></i> ۵ بهمن ۱۴۰۴</small>
                            <small class="text-dark"><i class="fas fa-comment-alt me-1 text-dark"></i> نظرات (۱۰)</small>
                        </div>
                        <div class="px-4 pb-4 bg-light rounded-bottom">
                            <div class="blog-text-inner">
                                <a href="#" class="h4">شیمی را بدون خطر و با لذت یاد بگیرید؛ معجزه شبیه‌ساز آنلاین</a>
                                <p class="mt-3 mb-4">در این پست می‌بینیم که کودکان چگونه می‌توانند واکنش‌های شیمیایی، انفجارهای رنگی و جدول تناوبی را در محیط مجازی ایمن تجربه کنند و همزمان مفاهیم پایه شیمی را عمیق یاد بگیرند.</p>
                            </div>
                            <div class="text-center">
                                <a href="#" class="btn btn-primary text-white px-4 py-2 mb-3 btn-border-radius">مشاهده جزئیات</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Blog End -->



  <section class="science-video-section">
  <div class="science-video-container">
    <div class="science-video-header">
      <h2>مجموعه ویدیوهای علمی</h2>
      <p>دنیای علم را با ویدیوهای آموزشی ما کشف کنید</p>
    </div>

    <div class="science-video-grid">
      <!-- تکرار این بلوک برای ویدیوهای بیشتر -->
      <article class="science-video-card">
        <div class="video-wrap">
          <iframe src="https://www.aparat.com/video/video/embed/videohash/j183v9p/vt/frame" allowFullScreen="true" webkitallowfullscreen="true" mozallowfullscreen="true"></iframe>
        </div>
        <div class="card-content">
          <h3>شگفتی‌های منظومه شمسی</h3>
          <p>سفری هیجان‌انگیز به اعماق فضا و آشنایی با سیارات همسایه زمین.</p>
        </div>
      </article>

      <article class="science-video-card">
        <div class="video-wrap">
          <iframe src="https://www.aparat.com/video/video/embed/videohash/z08cqs0/vt/frame" allowFullScreen="true" webkitallowfullscreen="true" mozallowfullscreen="true"></iframe>
        </div>
        <div class="card-content">
          <h3>سلول‌های بدن انسان</h3>
          <p>نگاهی به عملکرد شگفت‌انگیز میکروسکوپی در بدن هر یک از ما.</p>
        </div>
      </article>

      <article class="science-video-card">
        <div class="video-wrap">
          <iframe src="https://www.aparat.com/video/video/embed/videohash/vUM70/vt/frame" allowFullScreen="true" webkitallowfullscreen="true" mozallowfullscreen="true"></iframe>
        </div>
        <div class="card-content">
          <h3>واکنش‌های شیمیایی رنگارنگ</h3>
          <p>بررسی آزمایش‌های علمی جذاب و تغییرات مولکولی در آزمایشگاه.</p>
        </div>
      </article>

      
</section>
<style>
  .science-video-section {
    position: relative;
    padding: 80px 20px;
    direction: rtl;
    overflow: hidden;
    background: #fff0f5;
    animation: pulse-bg 8s ease infinite;
  }

  @keyframes pulse-bg {
    0%   { background-color: #fff0f5; }
    50%  { background-color: #ffc1dc; }
    100% { background-color: #fff0f5; }
  }

  .science-video-section::before {
    content: "";
    position: absolute;
    inset: -20%;
    background: radial-gradient(circle, rgba(255,105,180,0.18) 0%, rgba(255,105,180,0.06) 35%, transparent 70%);
    animation: floatGlow 10s ease-in-out infinite;
    pointer-events: none;
  }

  @keyframes floatGlow {
    0%   { transform: translate3d(-2%, -2%, 0) scale(1); opacity: 0.75; }
    50%  { transform: translate3d(2%, 2%, 0) scale(1.08); opacity: 1; }
    100% { transform: translate3d(-2%, -2%, 0) scale(1); opacity: 0.75; }
  }

  .science-video-container {
    position: relative;
    z-index: 2;
    max-width: 1200px;
    margin: 0 auto;
  }

  .science-video-header {
    text-align: center;
    margin-bottom: 50px;
  }

  .science-video-header h2,
  .science-video-header p,
  .science-video-card h3,
  .card-content p {
    text-shadow:
      0 0 8px rgba(255, 105, 180, 0.55),
      0 0 18px rgba(255, 105, 180, 0.28);
  }

  .science-video-header h2 {
    color: #7a174b;
    font-size: 2.2rem;
    margin: 0 0 10px;
    font-weight: 800;
  }

  .science-video-header p {
    color: #7a3c5f;
    margin: 0;
    font-size: 1rem;
  }

  .science-video-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
  }

  .science-video-card {
    position: relative;
    background: rgba(255, 255, 255, 0.6);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 182, 215, 0.75);
    border-radius: 22px;
    padding: 15px;
    box-shadow:
      0 0 18px rgba(255, 105, 180, 0.22),
      0 0 36px rgba(255, 105, 180, 0.10),
      0 14px 30px rgba(0, 0, 0, 0.06);
    transition: transform 0.35s ease, box-shadow 0.35s ease;
    animation: cardFloat 4s ease-in-out infinite;
  }

  .science-video-card:nth-child(2n) {
    animation-duration: 5s;
  }

  .science-video-card:nth-child(3n) {
    animation-duration: 6s;
  }

  @keyframes cardFloat {
    0%   { transform: translateY(0px) rotate(0deg); }
    50%  { transform: translateY(-8px) rotate(0.4deg); }
    100% { transform: translateY(0px) rotate(0deg); }
  }

  .science-video-card:hover {
    transform: translateY(-12px) scale(1.01);
    box-shadow:
      0 0 26px rgba(255, 105, 180, 0.42),
      0 0 60px rgba(255, 105, 180, 0.18),
      0 18px 38px rgba(0, 0, 0, 0.08);
  }

  .video-wrap {
    position: relative;
    padding-top: 56.25%;
    border-radius: 16px;
    overflow: hidden;
    background: #000;
    box-shadow:
      0 0 16px rgba(255, 105, 180, 0.35),
      inset 0 0 18px rgba(255, 105, 180, 0.12);
    animation: videoGlow 2.8s ease-in-out infinite;
  }

  @keyframes videoGlow {
    0%   { box-shadow: 0 0 14px rgba(255, 105, 180, 0.28), inset 0 0 14px rgba(255, 105, 180, 0.10); }
    50%  { box-shadow: 0 0 24px rgba(255, 105, 180, 0.55), inset 0 0 20px rgba(255, 105, 180, 0.18); }
    100% { box-shadow: 0 0 14px rgba(255, 105, 180, 0.28), inset 0 0 14px rgba(255, 105, 180, 0.10); }
  }

  .video-wrap iframe {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border: none;
  }

  .card-content {
    padding: 14px 6px 6px;
    text-align: center;
  }

  .science-video-card h3 {
    margin: 0 0 8px;
    color: #8a2056;
    font-size: 1.15rem;
    font-weight: 800;
  }

  .card-content p {
    margin: 0;
    color: #7d4b63;
    line-height: 1.8;
    font-size: 0.95rem;
  }

  /* تقویت حس درخشش با هاور */
  .science-video-card h3,
  .card-content p {
    transition: text-shadow 0.3s ease, color 0.3s ease;
  }

  .science-video-card:hover h3,
  .science-video-card:hover p {
    text-shadow:
      0 0 10px rgba(255, 105, 180, 0.85),
      0 0 22px rgba(255, 105, 180, 0.45);
    color: #9c1f61;
  }

  @media (max-width: 768px) {
    .science-video-header h2 {
      font-size: 1.8rem;
    }

    .science-video-grid {
      grid-template-columns: 1fr;
    }
  }

  .more-videos-button-container {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  margin-top: 50px;
}

.btn-more-videos {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 15px 40px;
  font-size: 1.1rem;
  font-weight: 700;
  color: white;
  background: linear-gradient(135deg, #ff6b9e, #ff98c1);
  border: none;
  border-radius: 50px;
  box-shadow: 0 8px 20px rgba(255, 105, 180, 0.45);
  text-decoration: none;
  cursor: pointer;
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.btn-more-videos:hover {
  transform: scale(1.05);
  box-shadow: 0 0 20px rgba(255, 105, 180, 0.6);
  color: #fff;
}


</style>

<section class="career-section" id="career-section">
  <div class="career-background-animation"></div>
  <div class="career-container">
    <div class="career-header">
      <h2>مسیر شغلی خودت را پیدا کن</h2>
      <p>اطلاعاتت را وارد کن تا بر اساس رشته، علاقه و آرزوهایت، چند مسیر شغلی مناسب بهت پیشنهاد داده شود.</p>
    </div>

    <div class="career-box">
      <div class="career-form">
        <div class="form-group">
          <label for="childName">نام:</label>
          <input type="text" id="childName" placeholder="مثلاً: سارا">
        </div>

        <div class="form-group">
          <label for="childAge">سن:</label>
          <input type="number" id="childAge" placeholder="مثلاً: 12">
        </div>

        <div class="form-group">
          <label for="childField">رشته یا علاقه اصلی:</label>
          <input type="text" id="childField" placeholder="مثلاً: ریاضی، هنر، کامپیوتر، علوم">
        </div>

        <div class="form-group">
          <label for="childDream">آرزوی تو چیست؟</label>
          <textarea id="childDream" rows="4" placeholder="مثلاً: دوست دارم پزشک شوم و به مردم کمک کنم"></textarea>
        </div>

        <div class="form-group">
          <label for="childSkill">چه چیزی را بیشتر دوست داری انجام بدهی؟</label>
          <input type="text" id="childSkill" placeholder="مثلاً: نقاشی، کدنویسی، آزمایش، طراحی">
        </div>

        <button class="career-btn" type="button" onclick="suggestCareer()">مشخص کن</button>
      </div>

      <div class="career-result" id="careerResult">
        <div class="result-header">
            <img src="[/mnt/data/icons/magic-wand.png"](https://storage.gapgpt.app/media/code_interpreter/1d41e9da-ce2c-473a-b573-f1689c92dd7d/magic-wand.png%22) alt="آیکن جادو" class="result-icon">
            <h3>پیشنهاد مسیر شغلی</h3>
        </div>
        <p>بعد از وارد کردن اطلاعات و زدن دکمه «مشخص کن»، اینجا نتیجه نمایش داده می‌شود.</p>
      </div>
    </div>
  </div>
</section>
<style>
  /* ----- Overall Section Styles ----- */
  .career-section {
    position: relative; /* برای قرار دادن انیمیشن پس‌زمینه */
    padding: 80px 20px;
    background: transparent; /* پس‌زمینه اصلی شفاف است */
    direction: rtl;
    overflow: hidden; /* برای اینکه انیمیشن بیرون نزند */
  }

  .career-background-animation {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.7), rgba(255, 180, 210, 0.4));
    animation: pulse-bg 10s ease infinite;
    z-index: -1; /* زیر محتوا قرار می‌گیرد */
  }

  @keyframes pulse-bg {
    0%   { background-position: 0% 50%; transform: scale(1.02); }
    50%  { background-position: 100% 50%; transform: scale(1.05); }
    100% { background-position: 0% 50%; transform: scale(1.02); }
  }

  .career-container {
    max-width: 1200px;
    margin: 0 auto;
    position: relative; /* برای اینکه عناصر داخل آن روی انیمیشن بیایند */
    z-index: 1;
  }

  .career-header {
    text-align: center;
    margin-bottom: 40px;
    padding: 0 15px; /* کمی فاصله برای صفحات کوچک */
  }

  .career-header h2 {
    font-size: clamp(1.8rem, 5vw, 2.8rem); /* سایز فونت واکنش‌گرا */
    color: #8a2056;
    margin-bottom: 10px;
    text-shadow: 0 0 15px rgba(255, 105, 180, 0.3);
  }

  .career-header p {
    color: #6f4b5f;
    font-size: clamp(0.9rem, 3vw, 1.1rem);
    line-height: 1.8;
  }

  /* ----- Career Box Layout ----- */
  .career-box {
    display: grid;
    grid-template-columns: 1fr 1fr; /* دو ستون اصلی */
    gap: 30px;
    background: rgba(255, 255, 255, 0.75);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255, 170, 210, 0.7);
    border-radius: 30px;
    padding: 35px;
    box-shadow: 0 0 35px rgba(255, 105, 180, 0.2), 0 15px 40px rgba(0,0,0,0.08);
  }

  /* ----- Form Styles ----- */
  .career-form,
  .career-result {
    background: rgba(255, 255, 255, 0.85);
    border-radius: 24px;
    padding: 30px;
    box-shadow: inset 0 0 25px rgba(255, 105, 180, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .career-form:hover,
  .career-result:hover {
      box-shadow: inset 0 0 30px rgba(255, 105, 180, 0.15), 0 0 20px rgba(255, 105, 180, 0.1);
  }


  .form-group {
    margin-bottom: 20px;
  }

  .form-group label {
    display: block;
    margin-bottom: 10px;
    color: #8a2056;
    font-weight: 700;
    font-size: 1.05rem;
  }

  .form-group input,
  .form-group textarea {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid #ffb8d4;
    border-radius: 14px;
    outline: none;
    font-size: 1rem;
    background: #fff;
    transition: 0.3s ease;
    box-sizing: border-box;
    box-shadow: 0 4px 10px rgba(255, 180, 210, 0.1);
  }

  .form-group input:focus,
  .form-group textarea:focus {
    border-color: #ff6b9e;
    box-shadow: 0 0 0 4px rgba(255, 105, 180, 0.2);
  }

  .form-group textarea {
    min-height: 100px;
    resize: vertical;
  }

  .career-btn {
    width: 100%;
    padding: 16px;
    border: none;
    border-radius: 15px;
    background: linear-gradient(135deg, #e91e63, #c2185b); /* رنگ صورتی تیره‌تر */
    color: #fff;
    font-size: 1.1rem;
    font-weight: 800;
    cursor: pointer;
    transition: 0.3s ease;
    box-shadow: 0 10px 25px rgba(233, 30, 99, 0.3);
    position: relative;
    overflow: hidden;
    z-index: 2;
  }

  .career-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #c2185b, #e91e63); /* گرادیانت معکوس برای هاور */
    z-index: 1;
    transition: transform 0.3s ease;
    transform: scale(0);
  }

  .career-btn:hover {
    transform: translateY(-3px) scale(1.01);
    box-shadow: 0 14px 30px rgba(233, 30, 99, 0.4);
  }
   .career-btn:hover::before {
    transform: scale(1);
  }

  /* ----- Result Styles ----- */
  .career-result .result-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    border-bottom: 1px dashed #ffb8d4;
    padding-bottom: 10px;
  }

  .career-result .result-icon {
    width: 35px;
    height: 35px;
    opacity: 0.8;
  }

  .career-result h3 {
    color: #8a2056;
    font-size: 1.4rem;
    margin: 0;
    text-shadow: 0 0 8px rgba(255, 105, 180, 0.2);
  }

  .career-result p,
  .career-result ul li {
    color: #6c4c5f;
    line-height: 1.9;
    font-size: 1rem;
  }

  .career-result ul {
    margin: 15px 0;
    padding-right: 20px;
  }

  .career-result ul li {
    margin-bottom: 8px;
    font-weight: 500;
    position: relative;
    padding-right: 25px; /* فضا برای آیکن */
  }

  .career-result ul li::before {
    content: '';
    position: absolute;
    right: 0;
    top: 8px; /* تنظیم ارتفاع */
    width: 12px;
    height: 12px;
    background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23e91e63"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/></svg>') no-repeat center; /* آیکن کوچک */
    background-size: contain;
  }

  /* ----- Roadmap Styles ----- */
  .roadmap-container {
    margin-top: 25px;
    padding: 15px;
    background: rgba(255, 250, 255, 0.6);
    border-radius: 16px;
    border: 1px dashed #ffb8d4;
  }

  .roadmap-container h4 {
    color: #e91e63;
    margin-top: 0;
    margin-bottom: 10px;
    font-size: 1.1rem;
  }

  .roadmap-container ol {
    margin: 0;
    padding-right: 20px;
    color: #6a4a5a;
    line-height: 1.7;
    font-size: 0.95rem;
  }

  .roadmap-container li {
    margin-bottom: 5px;
  }

  /* ----- Responsive Adjustments ----- */
  @media (max-width: 768px) {
    .career-box {
      grid-template-columns: 1fr; /* تک ستونه در صفحات کوچک */
    }
    .career-header h2 {
      font-size: 1.9rem;
    }
  }
</style>
<script>
  // --- Data for Careers ---
  const careersData = [
    { id: 1, name: "مهندس نرم‌افزار", field: ["ریاضی", "کامپیوتر", "فناوری", "کدنویسی", "حل مسئله"], icon: "code.png", roadmap: ["یادگیری برنامه‌نویسی", "کسب مهارت در زبان‌های پرکاربرد", "ساخت پروژه‌های نمونه", "جستجوی شغل"], source: "https://fa.wikipedia.org/wiki/%D9%85%D9%87%D9%86%D8%AF%D8%B3%D9%8A_%D9%86%D8%B1%D9%85%E2%80%8C%D8%A7%D9%81%D8%B2%D8%A7%D8%B1" },
    { id: 2, name: "طراح گرافیک", field: ["هنر", "طراحی", "نقاشی", "خلاقیت"], icon: "palette.png", roadmap: ["آشنایی با اصول طراحی", "یادگیری نرم‌افزارهای گرافیکی", "ساخت پورتفولیو", "کار روی پروژه‌های واقعی"], source: "https://fa.wikipedia.org/wiki/%D9%85%D9%87%D9%86%D8%AF%D8%B3%D9%8A_%D8%AC%D8%B1%D8%A7%D9%81%D9%8A%D9%83" },
    { id: 3, name: "پزشک", field: ["علوم", "پزشکی", "سلامت", "کمک به انسان", "آزمایش"], icon: "stethoscope.png", roadmap: ["موفقیت در کنکور", "گذراندن دوره پزشکی عمومی", "تخصص در یک گرایش", "خدمت یا طبابت"], source: "https://fa.wikipedia.org/wiki/%D9%BE%D8%B2%D8%B4%D9%83" },
    { id: 4, name: "دانشمند داده", field: ["ریاضی", "آمار", "کامپیوتر", "تحلیل داده", "کدنویسی"], icon: "chart-bar.png", roadmap: ["یادگیری آمار و ریاضی", "کدنویسی (Python/R)", "یادگیری ماشین", "کار با داده‌های بزرگ"], source: "https://fa.wikipedia.org/wiki/%D8%AF%D8%A7%D9%86%D8%B4%D9%85%D9%86%D8%AF_%D8%AF%D8%A7%D8%AF%D9%87" },
    { id: 5, name: "معمار", field: ["ریاضی", "هنر", "طراحی", "ساختمان", "فضا"], icon: "building.png", roadmap: ["ورود به دانشکده معماری", "یادگیری نرم‌افزارهای طراحی", "کار روی پروژه‌های دانشجویی و واقعی", "دریافت پروانه نظام مهندسی"], source: "https://fa.wikipedia.org/wiki/%D9%85%D8%B9%D9%85%D8%A7%D8%B1%D9%8A" },
    { id: 6, name: "وکیل", field: ["حقوق", "اجتماعی", "حل مسئله", "نطق"], icon: "gavel.png", roadmap: ["ورود به دانشکده حقوق", "گذراندن آزمون وکالت", "کارآموزی", "وکالت پایه یک"], source: "https://fa.wikipedia.org/wiki/%D9%88%D9%83%D9%8A%D9%84" },
    { id: 7, name: "معلم", field: ["آموزش", "کودکان", "دانش", "صبر"], icon: "chalkboard-teacher.png", roadmap: ["کسب مدرک تحصیلی مرتبط", "ورود به دانشگاه فرهنگیان یا آزمون استخدامی", "تدریس در مدارس"], source: "https://fa.wikipedia.org/wiki/%D9%85%D8%B9%D9%84%D9%85" },
    { id: 8, name: "نویسنده", field: ["ادبیات", "نوشتن", "داستان", "خلاقیت"], icon: "book-open.png", roadmap: ["مطالعه زیاد", "تمرین نوشتن", "شرکت در کارگاه‌های داستان‌نویسی", "چاپ اثر"], source: "https://fa.wikipedia.org/wiki/%D9%86%D9%88%D9%8A%D8%B3%D9%86%D8%AF%D9%87" },
    { id: 9, name: "انیماتور", field: ["هنر", "طراحی", "کامپیوتر", "خلاقیت", "داستان"], icon: "film.png", roadmap: ["یادگیری نرم‌افزارهای انیمیشن", "یادگیری اصول انیمیشن‌سازی", "ساخت پروژه‌های کوتاه", "کار در استودیوها"], source: "https://fa.wikipedia.org/wiki/%D8%A7%D9%86%D9%8A%D9%85%D8%A7%D8%B3%D9%8A%D9%88%D9%86" },
    { id: 10, name: "روانشناس", field: ["علوم", "اجتماعی", "کمک به انسان", "روابط"], icon: "users.png", roadmap: ["ورود به دانشکده روانشناسی", "گذراندن دوره کارشناسی و ارشد", "کار عملی با مراجعین"], source: "https://fa.wikipedia.org/wiki/%D8%B1%D9%88%D8%A7%D9%86%D8%B4%D9%86%D8%A7%D8%B3%D9%8A" },
    { id: 11, name: "خلبان", field: ["فیزیک", "مهندسی", "مسئولیت", "سفر"], icon: "plane.png", roadmap: ["کسب شرایط سنی و جسمانی", "طی کردن دوره خلبانی", "اخذ گواهینامه خلبانی", "استخدام در ایرلاین‌ها"], source: "https://fa.wikipedia.org/wiki/%D8%AE%D9%84%D8%A8%D8%A7%D9%86" },
    { id: 12, name: "آهنگساز", field: ["هنر", "موسیقی", "خلاقیت", "احساس"], icon: "music.png", roadmap: ["یادگیری ساز", "یادگیری تئوری موسیقی", "آهنگسازی و تنظیم", "انتشار آثار"], source: "https://fa.wikipedia.org/wiki/%D8%A2%D9%87%D9%86%D8%B3%D8%A7%D8%B2" },
    { id: 13, name: "دندانپزشک", field: ["علوم", "پزشکی", "دقت", "سلامت دهان"], icon: "tooth.png", roadmap: ["موفقیت در کنکور", "ورود به دانشکده دندانپزشکی", "گذراندن دوره عمومی", "تخصص (اختیاری)"], source: "https://fa.wikipedia.org/wiki/%D8%AF%D9%86%D8%AF%D8%A7%D9%86%D9%BE%D8%B2%D8%B4%D9%83" },
    { id: 14, name: "عکاس", field: ["هنر", "خلاقیت", "طبیعت", "اجتماعی"], icon: "camera.png", roadmap: ["یادگیری اصول عکاسی", "کار با دوربین", "تمرین و کسب تجربه", "ساخت نمونه کار"], source: "https://fa.wikipedia.org/wiki/%D8%B9%DA%A9%D8%A7%D8%B3" },
    { id: 15, name: "ورزشکار حرفه‌ای", field: ["ورزش", "تلاش", "قدرت بدنی", "موفقیت"], icon: "running.png", roadmap: ["انتخاب رشته ورزشی", "تمرین مستمر و منظم", "شرکت در مسابقات", "تبدیل شدن به ورزشکار حرفه‌ای"], source: "https://fa.wikipedia.org/wiki/%D9%88%D8%B1%D8%B2%D8%B4%DA%A9%D8%A7%D8%B1_%D8%AD%D8%B1%D9%81%D9%87%E2%80%8C%D8%A7%D9%8A" },
    { id: 16, name: "کارآفرین", field: ["کسب و کار", "مدیریت", "نوآوری", "ریسک‌پذیری"], icon: "briefcase.png", roadmap: ["ایده‌یابی", "تحقیقات بازار", "تدوین طرح کسب و کار", "جذب سرمایه و راه‌اندازی"], source: "https://fa.wikipedia.org/wiki/%D9%83%D8%A7%D8%B1%D8%A2%D9%81%D8%B1%D9%8A%D9%86" },
    { id: 17, name: "زیست‌شناس", field: ["علوم", "طبیعت", "تحقیق", "آزمایش"], icon: "dna.png", roadmap: ["ورود به رشته زیست‌شناسی", "یادگیری مباحث پایه", "انتخاب گرایش (ژنتیک، میکروب‌شناسی و ...)", "انجام پژوهش"], source: "https://fa.wikipedia.org/wiki/%D8%B2%D9%8A%D8%B3%D8%AA%E2%80%8C%D8%B4%D9%86%D8%A7%D8%B3%D9%8A" },
    { id: 18, name: "شیمی‌دان", field: ["علوم", "آزمایش", "مواد", "تحقیق"], icon: "flask.png", roadmap: ["ورود به رشته شیمی", "آشنایی با مفاهیم پایه", "انتخاب گرایش", "انجام آزمایشات علمی"], source: "https://fa.wikipedia.org/wiki/%D8%B4%D9%8A%D9%85%D9%8A%D8%AF%D8%A7%D9%86" },
    { id: 19, name: "فیزیکدان", field: ["ریاضی", "علوم", "کائنات", "تحقیق"], icon: "atom.png", roadmap: ["ورود به رشته فیزیک", "یادگیری نظریه‌ها و اصول", "انجام محاسبات و آزمایشات", "پژوهش در زمینه‌های مختلف"], source: "https://fa.wikipedia.org/wiki/%D9%81%D9%8A%D8%B2%D9%8A%D9%83%D8%AF%D8%A7%D9%86" },
    { id: 20, name: "منجم", field: ["فیزیک", "ریاضی", "کائنات", "تحقیق"], icon: "stars.png", roadmap: ["مطالعه فیزیک و اخترشناسی", "یادگیری کار با تلسکوپ", "تحلیل داده‌های آسمانی", "ارائه یافته‌ها"], source: "https://fa.wikipedia.org/wiki/%D9%85%D9%86%D8%AC%D9%85" },
    { id: 21, name: "زمین‌شناس", field: ["علوم", "زمین", "کوهنوردی", "تحقیق"], icon: "mountain.png", roadmap: ["ورود به رشته زمین‌شناسی", "یادگیری ساختار زمین", "مطالعه فسیل‌ها و مواد معدنی", "انجام مطالعات میدانی"], source: "https://fa.wikipedia.org/wiki/%D8%B2%D9%85%D9%8A%D9%86%E2%80%8C%D8%B4%D9%86%D8%A7%D8%B3%D9%8A" },
    { id: 22, name: "اقتصاددان", field: ["ریاضی", "اجتماعی", "کسب و کار", "تحلیل"], icon: "money-bill-wave.png", roadmap: ["ورود به رشته اقتصاد", "یادگیری مدل‌های اقتصادی", "تحلیل بازار", "پیش‌بینی روندها"], source: "https://fa.wikipedia.org/wiki/%D8%A7%D9%82%D8%AA%D8%B5%D8%A7%D8%AF%D8%AF%D8%A7%D9%86" },
    { id: 23, name: "برنامه‌نویس موبایل", field: ["کامپیوتر", "کدنویسی", "اپلیکیشن", "خلاقیت"], icon: "mobile-alt.png", roadmap: ["یادگیری زبان‌های مرتبط (Swift/Kotlin)", "کار با SDK ها", "طراحی رابط کاربری", "انتشار اپلیکیشن"], source: "https://fa.wikipedia.org/wiki/%D8%A8%D8%B1%D9%86%D8%A7%D9%85%D9%87%E2%80%8C%D9%86%D9%88%D9%8A%D8%B3%D9%8A_%D9%85%D9%88%D8%A8%D8%A7%D9%8A%D9%84" },
    { id: 24, name: "مدیر پروژه", field: ["مدیریت", "برنامه‌ریزی", "رهبری", "ارتباطات"], icon: "tasks.png", roadmap: ["کسب تجربه در یک حوزه", "یادگیری متدولوژی‌های مدیریت پروژه", "اخذ گواهینامه‌های مرتبط (PMP)", "هدایت تیم‌ها"], source: "https://fa.wikipedia.org/wiki/%D9%85%D8%AF%D9%8A%D8%B1%D9%8A%D8%AA_%D9%BE%D8%B1%D9%88%DA%98%D9%87" },
    { id: 25, name: "طراح مد", field: ["هنر", "خلاقیت", "لباس", "پارچه"], icon: "tshirt.png", roadmap: ["یادگیری طراحی لباس", "آشنایی با پارچه و دوخت", "طراحی کالکشن", "ارائه در فشن شوها"], source: "https://fa.wikipedia.org/wiki/%D8%B7%D8%B1%D8%A7%D8%AD_%D9%85%D8%AF" },
    { id: 26, name: "مترجم", field: ["زبان", "ادبیات", "ارتباطات", "دقت"], icon: "language.png", roadmap: ["تسلط کامل بر حداقل دو زبان", "یادگیری اصول ترجمه", "تمرین ترجمه متون مختلف", "همکاری با شرکت‌ها"], source: "https://fa.wikipedia.org/wiki/%D9%85%D8%AA%D8%B1%D8%AC%D9%85" },
    { id: 27, name: "کارگردان فیلم", field: ["هنر", "داستان", "خلاقیت", "اجتماعی"], icon: "video.png", roadmap: ["مطالعه سینما", "یادگیری فیلمنامه‌نویسی", "کار در پروژه‌های فیلمسازی", "ساخت فیلم کوتاه"], source: "https://fa.wikipedia.org/wiki/%D9%83%D8%A7%D8%B1%DA%AF%D8%B1%D8%AF%D8%A7%D9%86_%D9%81%D9%8A%D9%84%D9%85" },
    { id: 28, name: "روزنامه‌نگار", field: ["اجتماعی", "نوشتن", "اخبار", "تحقیق"], icon: "newspaper.png", roadmap: ["مطالعه علوم ارتباطات", "یادگیری فنون مصاحبه و گزارش", "کارآموزی در رسانه‌ها", "تولید محتوای خبری"], source: "https://fa.wikipedia.org/wiki/%D8%B1%D9%88%D8%B2%D9%86%D8%A7%D9%85%D9%87%E2%80%8C%D9%86%DA%AF%D8%A7%D8%B1" },
    { id: 29, name: "مربی بدنسازی", field: ["ورزش", "سلامت", "تغذیه", "قدرت"], icon: "dumbbell.png", roadmap: ["کسب دانش در مورد بدن انسان", "یادگیری تمرینات و تغذیه", "اخذ مدرک مربیگری", "کمک به دیگران برای رسیدن به تناسب اندام"], source: "https://fa.wikipedia.org/wiki/%D9%85%D8%B1%D8%A8%D9%8A_%D8%A8%D8%AF%D9%86%D8%B3%D8%A7%D8%B2%D9%8A" },
    { id: 30, name: "مهندس برق", field: ["ریاضی", "فیزیک", "برق", "الکترونیک"], icon: "bolt.png", roadmap: ["ورود به رشته مهندسی برق", "یادگیری مدارهای الکتریکی", "آشنایی با سیستم‌های قدرت و مخابرات", "انجام پروژه‌های عملی"], source: "https://fa.wikipedia.org/wiki/%D9%85%D9%87%D9%86%D8%AF%D8%B3%D9%8A_%D8%A8%D8%B1%D9%82" },
    { id: 31, name: "مهندس مکانیک", field: ["ریاضی", "فیزیک", "مکانیک", "طراحی"], icon: "cogs.png", roadmap: ["ورود به رشته مهندسی مکانیک", "یادگیری ترمودینامیک و سیالات", "طراحی و ساخت قطعات", "کار در صنعت"], source: "https://fa.wikipedia.org/wiki/%D9%85%D9%87%D9%86%D8%AF%D8%B3%D9%8A_%D9%85%D9%83%D8%A7%D9%86%D9%8A%D9%83" },
    { id: 32, name: "مهندس عمران", field: ["ریاضی", "فیزیک", "ساخت و ساز", "مدیریت"], icon: "hard-hat.png", roadmap: ["ورود به رشته مهندسی عمران", "یادگیری سازه و مصالح", "طراحی و نظارت بر پروژه‌ها", "مدیریت ساخت"], source: "https://fa.wikipedia.org/wiki/%D9%85%D9%87%D9%86%D8%AF%D8%B3%D9%8A_%D8%B9%D9%85%D8%B1%D8%A7%D9%86" },
    { id: 33, name: "دندانپزشک اطفال", field: ["پزشکی", "کودکان", "دقت", "صبوری"], icon: "baby.png", roadmap: ["دندانپزشکی عمومی", "تخصص در دندانپزشکی اطفال", "کار با کودکان"], source: "https://fa.wikipedia.org/wiki/%D8%AF%D9%86%D8%AF%D8%A7%D9%86%D9%BE%D8%B2%D8%B4%D9%83_%D8%A7%D8%B7%D9%81%D8%A7%D9%84" },
    { id: 34, name: "مدرس زبان", field: ["زبان", "آموزش", "ارتباطات"], icon: "language.png", roadmap: ["تسلط بر زبان", "یادگیری اصول تدریس", "کسب تجربه", "تدریس در موسسات یا خصوصی"], source: "https://fa.wikipedia.org/wiki/%D8%A2%D9%85%D9%88%D8%B2%D8%B4_%D8%B2%D8%A8%D8%A7%D9%86" },
    { id: 35, name: "کتابدار", field: ["مطالعه", "سازماندهی", "کمک به دیگران"], icon: "book.png", roadmap: ["لیسانس یا فوق لیسانس کتابداری", "مهارت در سیستم‌های اطلاعاتی", "خدمات کتابخانه‌ای"], source: "https://fa.wikipedia.org/wiki/%D9%83%D8%AA%D8%A7%D8%A8%D8%AF%D8%A7%D8%B1" },
    { id: 36, name: "باستان‌شناس", field: ["تاریخ", "تحقیق", "سفر", "کاوش"], icon: "digging.png", roadmap: ["ورود به رشته باستان‌شناسی", "یادگیری روش‌های کاوش", "کار میدانی", "تحلیل یافته‌ها"], source: "https://fa.wikipedia.org/wiki/%D8%A8%D8%A7%D8%B3%D8%AA%D8%A7%D9%86%E2%80%8C%D8%B4%D9%86%D8%A7%D8%B3%D9%8A" },
    { id: 37, name: "شیمی‌دان داروسازی", field: ["شیمی", "پزشکی", "دارو", "تحقیق"], icon: "pills.png", roadmap: ["رشته شیمی یا داروسازی", "تمرکز بر تحقیق و توسعه دارو", "آزمایشات بالینی"], source: "https://fa.wikipedia.org/wiki/%D8%AF%D8%A7%D8%B1%D9%88%D8%B3%D8%A7%D8%B2%D9%8A" },
    { id: 38, name: "کارشناس شبکه", field: ["کامپیوتر", "شبکه", "امنیت"], icon: "network-wired.png", roadmap: ["آشنایی با مفاهیم شبکه", "یادگیری پیکربندی روتر و سوئیچ", "اخذ مدارک (CCNA)", "مدیریت شبکه‌ها"], source: "https://fa.wikipedia.org/wiki/%D9%85%D8%AF%D9%8A%D8%B1%D9%8A%D8%AA_%D8%B4%D8%A8%D9%83%D9%87" },
    { id: 39, name: "بازی‌ساز", field: ["کامپیوتر", "هنر", "خلاقیت", "کدنویسی"], icon: "gamepad.png", roadmap: ["یادگیری موتورهای بازی‌سازی (Unity/Unreal)", "برنامه‌نویسی بازی", "طراحی مراحل و شخصیت‌ها", "تست و انتشار"], source: "https://fa.wikipedia.org/wiki/%D8%AA%D9%88%D9%84%D9%8A%D8%AF_%D8%A8%D8%A7%D8%B2%D9%8A_%D9%83%D8%A7%D9%85%D9%BE%D9%8A%D9%88%D8%AA%D8%B1%D9%8A" },
    { id: 40, name: "مترجم همزمان", field: ["زبان", "ارتباطات", "سرعت عمل", "تمرکز"], icon: "microphone-alt.png", roadmap: ["تسلط عالی بر حداقل دو زبان", "دوره تخصصی ترجمه همزمان", "تمرین زیاد"], source: "https://fa.wikipedia.org/wiki/%D9%85%D8%AA%D8%B1%D8%AC%D9%85_%D9%87%D9%85%D8%B2%D9%85%D8%A7%D9%86" },
    { id: 41, name: "متخصص تغذیه", field: ["سلامت", "پزشکی", "علوم", "رژیم غذایی"], icon: "apple-alt.png", roadmap: ["ورود به رشته تغذیه", "آشنایی با مواد غذایی و بدن", "ارائه رژیم‌های مناسب", "مشاوره سلامتی"], source: "https://fa.wikipedia.org/wiki/%D8%AA%D8%BA%D8%B0%D9%8A%D9%87" },
    { id: 42, name: "مدرس موسیقی", field: ["موسیقی", "آموزش", "ساز", "صبر"], icon: "music.png", roadmap: ["تسلط بر یک ساز", "یادگیری تئوری موسیقی", "توانایی انتقال مفاهیم", "تدریس به هنرجویان"], source: "https://fa.wikipedia.org/wiki/%D8%A2%D9%85%D9%88%D8%B2%D8%B4_%D9%85%D9%88%D8%B3%D9%8A%D9%82%D9%8A" },
    { id: 43, name: "کارشناس منابع انسانی", field: ["مدیریت", "روانشناسی", "ارتباطات", "سازمان"], icon: "users.png", roadmap: ["رشته‌های مرتبط (مدیریت، روانشناسی)", "یادگیری قوانین کار", "مدیریت استعدادها", "بهبود فضای سازمانی"], source: "https://fa.wikipedia.org/wiki/%D9%85%D9%86%D8%A7%D8%A8%D8%B9_%D8%A7%D9%86%D8%B3%D8%A7%D9%86%D9%8A" },
    { id: 44, name: "مهندس پزشکی", field: ["مهندسی", "پزشکی", "تکنولوژی"], icon: "medical- கருவிகள்.png", roadmap: ["رشته مهندسی (برق، مکانیک)", "تخصص در تجهیزات پزشکی", "تعمیر و نگهداری", "طراحی تجهیزات"], source: "https://fa.wikipedia.org/wiki/%D9%85%D9%87%D9%86%D8%AF%D8%B3%D9%8A_%D8%A8%D9%87%D8%AF%D8%A7%D8%B4%D8%AA%D9%8A" },
    { id: 45, name: "مهندس کشاورزی", field: ["علوم", "طبیعت", "زمین", "تولید"], icon: "seedling.png", roadmap: ["ورود به رشته مهندسی کشاورزی", "یادگیری کشت و پرورش", "مدیریت مزارع", "تحقیق در بهبود محصولات"], source: "https://fa.wikipedia.org/wiki/%D9%85%D9%87%D9%86%D8%AF%D8%B3%D9%8A_%D9%83%D8%B4%D8%A7%D9%88%D8%B1%D8%B2%D9%8A" },
    { id: 46, name: "کارشناس محیط زیست", field: ["علوم", "طبیعت", "تحقیق", "حفاظت"], icon: "leaf.png", roadmap: ["رشته‌های مرتبط (محیط زیست، منابع طبیعی)", "مطالعه اکوسیستم‌ها", "ارزیابی اثرات زیست‌محیطی", "فعالیت در جهت حفاظت"], source: "https://fa.wikipedia.org/wiki/%D9%85%D8%AD%D9%8A%D8%B7_%D8%B2%D9%8A%D8%B3%D8%AA" },
    { id: 47, name: "هتلدار", field: ["مدیریت", "گردشگری", "خدمات", "اجتماعی"], icon: "hotel.png", roadmap: ["تحصیل در هتلداری یا مدیریت گردشگری", "کسب تجربه در بخش‌های مختلف هتل", "مدیریت هتل"], source: "https://fa.wikipedia.org/wiki/%D9%87%D8%AA%D9%84%D8%AF%D8%A7%D8%B1%D9%8A" },
    { id: 48, name: "مستندساز", field: ["اجتماعی", "هنر", "تحقیق", "روایت"], icon: "video.png", roadmap: ["یادگیری فیلمسازی مستند", "تحقیق و پژوهش", "مصاحبه و تصویربرداری", "تدوین و روایت"], source: "https://fa.wikipedia.org/wiki/%D9%81%D9%8A%D9%84%D9%85_%D9%85%D8%B3%D8%AA%D9%86%D8%AF" },
    { id: 49, name: "طراح داخلی", field: ["هنر", "معماری", "خلاقیت", "فضا"], icon: "couch.png", roadmap: ["یادگیری اصول طراحی داخلی", "آشنایی با سبک‌ها و متریال‌ها", "کار روی پروژه‌های مسکونی و تجاری"], source: "https://fa.wikipedia.org/wiki/%D8%B7%D8%B1%D8%A7%D8%AD%D9%8A_%D8%AF%D8%A7%D8%AE%D9%84%D9%8A" },
    { id: 50, name: "صنعتگر", field: ["هنر", "ساخت", "خلاقیت", "مواد"], icon: "hammer.png", roadmap: ["یادگیری یک هنر دستی (سفالگری، نجاری، فلزکاری)", "ساخت آثار هنری", "بازاریابی و فروش"], source: "https://fa.wikipedia.org/wiki/%D8%B5%D9%86%D8%B9%D8%AA%DA%AF%D8%B1" },
    { id: 51, name: "پژوهشگر", field: ["تحقیق", "علم", "دانش", "تجزیه و تحلیل"], icon: "research.png", roadmap: ["تحصیلات تکمیلی (کارشناسی ارشد/دکترا)", "تعریف مسئله پژوهشی", "انجام تحقیق و انتشار نتایج"], source: "https://fa.wikipedia.org/wiki/%D9%BE%DA%95%D9%88%D9%87%D8%B4" },
    { id: 52, name: "فضانورد", field: ["فیزیک", "مهندسی", "علم", "ماجراجویی"], icon: "rocket.png", roadmap: ["تحصیلات عالی در رشته‌های علمی/مهندسی", "تجربه پرواز یا فعالیت‌های مرتبط", "انتخاب و آموزش توسط سازمان فضایی"], source: "https://fa.wikipedia.org/wiki/%D9%81%D8%B6%D8%A7%D9%86%D9%88%D8%B1%D8%AF" },
    { id: 53, name: "کارشناس انرژی", field: ["مهندسی", "محیط زیست", "فیزیک", "مدیریت"], icon: "energy-lightning.png", roadmap: ["رشته مهندسی (برق، مکانیک، شیمی)", "تخصص در انرژی‌های تجدیدپذیر یا مدیریت انرژی", "پروژه‌های انرژی"], source: "https://fa.wikipedia.org/wiki/%D8%A7%D9%86%D8%B1%DA%98%D9%8A" },
    { id: 54, name: "تدوینگر فیلم", field: ["هنر", "فناوری", "داستان", "خلاقیت"], icon: "film.png", roadmap: ["یادگیری نرم‌افزارهای تدوین (Premiere, Final Cut)", "آشنایی با اصول روایت بصری", "تدوین فیلم‌های کوتاه و بلند"], source: "https://fa.wikipedia.org/wiki/%D8%AA%D8%AF%D9%88%D9%8A%D9%86" },
    { id: 55, name: "مهندس رباتیک", field: ["مهندسی", "کامپیوتر", "مکانیک", "برق"], icon: "robot.png", roadmap: ["رشته‌های مهندسی مرتبط", "یادگیری برنامه‌نویسی ربات‌ها", "طراحی و ساخت ربات", "کار در اتوماسیون صنعتی"], source: "https://fa.wikipedia.org/wiki/%D8%B1%D9%88%D8%A8%D9%88%D8%AA%D9%8A%D9%83" },
    { id: 56, name: "طراح بازی‌های رومیزی", field: ["هنر", "منطق", "اجتماعی", "خلاقیت"], icon: "chess-board.png", roadmap: ["یادگیری اصول طراحی بازی", "ایده‌پردازی و نمونه‌سازی", "تست و بازخورد", "عرضه بازی"], source: "https://fa.wikipedia.org/wiki/%D8%A8%D8%A7%D8%B2%D9%8A_%D8%B1%D9%88%D9%85%D9%8A%D8%B2%D9%8A" },
    { id: 57, name: "کارشناس مالی", field: ["ریاضی", "اقتصاد", "کسب و کار", "تحلیل"], icon: "wallet.png", roadmap: ["ورود به رشته مالی یا مدیریت", "یادگیری سرمایه‌گذاری و تحلیل بازار", "مشاوره مالی", "مدیریت سرمایه"], source: "https://fa.wikipedia.org/wiki/%D8%AA%D9%85%D9%88%D9%84%D9%83_%D8%A8%D8%A7%D8%B2%D8%A7%D8%B1" },
    { id: 58, name: "مهندس هوافضا", field: ["ریاضی", "فیزیک", "مهندسی", "هواپیما", "فضا"], icon: "space-shuttle.png", roadmap: ["ورود به رشته مهندسی هوافضا", "یادگیری آیرودینامیک و پیشرانش", "طراحی هواپیما و فضاپیما", "تحقیق و توسعه"], source: "https://fa.wikipedia.org/wiki/%D9%85%D9%87%D9%86%D8%AF%D8%B3%D9%8A_%D9%87%D9%88%D8%A7%D9%81%D8%B6%D8%A7" },
    { id: 59, name: "دستیار مجازی", field: ["اداری", "فناوری", "ارتباطات", "سازماندهی"], icon: "user-cog.png", roadmap: ["مهارت‌های اداری و سازمانی", "تسلط بر نرم‌افزارهای آفیس و ابزارهای آنلاین", "مدیریت زمان و وظایف", "ارائه خدمات از راه دور"], source: "https://fa.wikipedia.org/wiki/%D8%AF%D8%B3%D8%AA%D9%8A%D8%A7%D8%B1_%D9%85%D8%AC%D8%A7%D8%B2%D9%8A" },
    { id: 60, name: "مربی زندگی (Life Coach)", field: ["روانشناسی", "اجتماعی", "کمک به انسان", "توسعه فردی"], icon: "heart.png", roadmap: ["یادگیری اصول کوچینگ", "توسعه مهارت‌های شنیداری و پرسشگری", "کمک به افراد برای رسیدن به اهدافشان"], source: "https://fa.wikipedia.org/wiki/%D9%85%D8%B1%D8%A8%D9%8A_%D8%B2%D9%86%D8%AF%D8%AF%D9%87" }
  ];

  // --- Function to get career suggestions ---
  function suggestCareer() {
    const name = document.getElementById("childName").value.trim();
    const age = document.getElementById("childAge").value.trim();
    const fieldInput = document.getElementById("childField").value.trim().toLowerCase();
    const dreamInput = document.getElementById("childDream").value.trim().toLowerCase();
    const skillInput = document.getElementById("childSkill").value.trim().toLowerCase();

    let matchedCareers = [];
    const MAX_SUGGESTIONS = 5; // تعداد شغل‌های پیشنهادی

    // Combine all inputs for better matching
    const allInputs = `${fieldInput} ${dreamInput} ${skillInput}`;

    // Filter careers based on inputs
    careersData.forEach(career => {
      let score = 0;
      // Check for direct matches in fields
      career.field.forEach(f => {
        if (allInputs.includes(f.toLowerCase())) {
          score += 2; // Higher score for direct field match
        }
      });
      // Add bonus for dream/skill keyword matches
      if (dreamInput.includes(career.name.toLowerCase()) || skillInput.includes(career.name.toLowerCase())) {
        score += 3;
      }
      // Basic age consideration (optional, can be expanded)
      if (age && age < 10 && career.name.toLowerCase().includes("کودک")) {
          score += 1;
      } else if (age && age >= 16 && career.name.toLowerCase().includes("حرفه")) {
          score += 1;
      }

      if (score > 0) {
        matchedCareers.push({ ...career, score: score });
      }
    });

    // Sort by score in descending order
    matchedCareers.sort((a, b) => b.score - a.score);

    // Get top suggestions
    const topCareers = matchedCareers.slice(0, MAX_SUGGESTIONS).map(c => c);

    // If no strong matches, provide a default set or a message
    if (topCareers.length === 0) {
      // Fallback to some general careers if no specific match
      topCareers.push(...careersData.filter(c => c.field.includes("مدیریت") || c.field.includes("خلاقیت")).slice(0, MAX_SUGGESTIONS));
      if (topCareers.length === 0) { // Ultimate fallback
          topCareers.push(careersData[0], careersData[1], careersData[2]);
      }
    }

    // --- Display Results ---
    const resultBox = document.getElementById("careerResult");
    let resultHTML = `
      <div class="result-header">
          <img src="[/mnt/data/icons/magic-wand.png"](https://storage.gapgpt.app/media/code_interpreter/1d41e9da-ce2c-473a-b573-f1689c92dd7d/magic-wand.png%22) alt="آیکن جادو" class="result-icon">
          <h3>${name ? `سلام ${name} عزیز!` : "سلام!"}</h3>
      </div>
      <p>بر اساس اطلاعاتی که دادی، این مسیرها می‌تونن برات جالب باشن:</p>
      <div class="suggested-careers-list">
    `;

    if (topCareers.length > 0) {
      topCareers.forEach(career => {
        resultHTML += `
          <div class="career-suggestion-item">
            <img src="[/mnt/data/icons/${career.icon}"](https://storage.gapgpt.app/media/code_interpreter/1d41e9da-ce2c-473a-b573-f1689c92dd7d/%24%7Bcareer.icon%7D%22) alt="${career.name}" class="career-icon">
            <div class="career-details">
              <h4>${career.name}</h4>
              <p><strong>علاقه‌مندی‌ها:</strong> ${career.field.join(", ")}</p>
              ${career.roadmap ? `
                <div class="roadmap-container">
                  <h4>مسیر یادگیری:</h4>
                  <ol>
                    ${career.roadmap.map(step => `<li>${step}</li>`).join("")}
                  </ol>
                </div>
              ` : ''}
              ${career.source ? `
                <a href="${career.source}" target="_blank" class="source-link">بیشتر بدان...</a>
              ` : ''}
            </div>
          </div>
        `;
      });
    } else {
      resultHTML += "<p>متاسفانه نتونستیم پیشنهاد دقیقی پیدا کنیم. لطفاً اطلاعات بیشتری وارد کن.</p>";
    }

    resultHTML += `</div><p style="margin-top:20px; font-size: 0.9rem;"><strong>سن:</strong> ${age || "نامشخص"}</p>`;
    resultBox.innerHTML = resultHTML;
  }

  // --- Placeholder for icon URLs ---
  // Make sure you have these icon files in [/mnt/data/icons/](https://storage.gapgpt.app/media/code_interpreter/1d41e9da-ce2c-473a-b573-f1689c92dd7d/)
  // Example filenames: code.png, palette.png, stethoscope.png, etc.
</script>

<style>
  /* --- Styles for Suggested Careers --- */
  .suggested-careers-list {
    display: flex;
    flex-direction: column;
    gap: 25px;
    margin-top: 20px;
  }

  .career-suggestion-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    background: rgba(255, 255, 255, 0.7);
    padding: 15px;
    border-radius: 16px;
    box-shadow: 0 6px 15px rgba(255, 105, 180, 0.1);
    border: 1px solid rgba(255, 180, 210, 0.5);
  }

  .career-icon {
    width: 45px;
    height: 45px;
    margin-top: 5px; /* برای تراز بهتر با متن */
    flex-shrink: 0; /* جلوگیری از کوچک شدن آیکن */
  }

  .career-details {
    flex-grow: 1;
  }

  .career-details h4 {
    color: #e91e63;
    margin: 0 0 8px 0;
    font-size: 1.2rem;
  }

  .career-details p {
    margin: 0 0 10px 0;
    color: #6c4c5f;
    font-size: 0.95rem;
  }

  .source-link {
    display: inline-block;
    margin-top: 10px;
    color: #c2185b;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
  }

  .source-link:hover {
    color: #f48fb1;
    text-decoration: underline;
  }

  /* --- Roadmap Styles (already included in CSS block above, but good to have here for clarity) --- */
  .roadmap-container {
    margin-top: 15px;
    padding: 15px;
    background: rgba(255, 250, 255, 0.7);
    border-radius: 16px;
    border: 1px dashed #ffb8d4;
  }

  .roadmap-container h4 {
    color: #e91e63;
    margin-top: 0;
    margin-bottom: 10px;
    font-size: 1.05rem;
  }

  .roadmap-container ol {
    margin: 0;
    padding-right: 20px;
    color: #6a4a5a;
    line-height: 1.7;
    font-size: 0.9rem;
  }

  .roadmap-container li {
    margin-bottom: 6px;
  }

  /* --- Make sure the career-result has enough height for content --- */
  #careerResult {
    min-height: 300px; /* A minimum height to avoid layout shifts */
  }

</style>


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