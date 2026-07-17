<?php
session_start();
require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$pdo = getPDO();

// شرکت در دوره جدید (اگر فرم ارسال شده باشد)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll_program_id'])) {
    $program_id = (int)$_POST['enroll_program_id'];
    
    // چک نکن ثبت‌نام تکراری باشه
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id = ? AND program_id = ?");
    $stmt->execute([$_SESSION['user_id'], $program_id]);
    if ($stmt->fetchColumn() == 0) {
        $stmt = $pdo->prepare("INSERT INTO enrollments (user_id, program_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $program_id]);
    }
    // رفرش صفحه برای نمایش به‌روز
    header("Location: student_dashboard.php");
    exit;
}

// لیست همه دوره‌های منتشرشده
$stmt = $pdo->query("SELECT * FROM programs WHERE status = 'published' ORDER BY created_at DESC");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// دوره‌های من (JOIN با enrollments)
$stmt = $pdo->prepare("
    SELECT p.*, e.progress_percentage 
    FROM programs p 
    JOIN enrollments e ON p.id = e.program_id 
    WHERE e.user_id = ?
    ORDER BY e.enrolled_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$myCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد دانش‌آموز | علوم‌بازی</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.4/dist/css/vazirmatn.min.css" rel="stylesheet">
    <style>
        :root { --primary: #ec4899; --primary-dark: #db2777; --light-bg: #fff0f8; }
        body { font-family: 'Vazirmatn', sans-serif; background: var(--light-bg); }
        .card { border-radius: 16px; box-shadow: 0 8px 30px rgba(236,72,153,0.15); transition: transform 0.3s; }
        .card:hover { transform: translateY(-8px); }
        .progress { height: 8px; border-radius: 10px; background: #f5d0e8; }
        .btn-enroll { background: linear-gradient(90deg, var(--primary), var(--primary-dark)); border: none; }
    </style>
</head>
<body class="p-4 p-md-5">

<div class="container">
    <h1 class="text-center text-primary mb-5 fw-bold">
        خوش آمدی <?php echo htmlspecialchars($_SESSION['first_name']); ?> عزیز! 🌟
    </h1>

    <!-- دوره‌های من -->
    <h3 class="mb-4 text-primary">دوره‌های من</h3>
    <?php if (empty($myCourses)): ?>
        <div class="alert alert-info text-center p-4 rounded-4">
            <i class="fas fa-info-circle fa-2x mb-3 d-block"></i>
            هنوز هیچ دوره‌ای انتخاب نکردی!<br>
            از لیست زیر یکی رو شروع کن 😊
        </div>
    <?php else: ?>
        <div class="row g-4 mb-5">
            <?php foreach ($myCourses as $course): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <?php if ($course['image']): ?>
                            <img src="<?php echo htmlspecialchars($course['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($course['title']); ?>">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                            <p class="card-text text-muted flex-grow-1">
                                <?php echo htmlspecialchars(substr($course['description'], 0, 100)) . '...'; ?>
                            </p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small>پیشرفت:</small>
                                    <small><?php echo $course['progress_percentage']; ?>%</small>
                                </div>
                                <div class="progress mb-3">
                                    <div class="progress-bar bg-primary" role="progressbar" 
                                         style="width: <?php echo $course['progress_percentage']; ?>%;" 
                                         aria-valuenow="<?php echo $course['progress_percentage']; ?>" 
                                         aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <a href="course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary w-100">ادامه دوره</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- دوره‌های موجود -->
    <h3 class="mb-4 text-primary">دوره‌های موجود</h3>
    <?php if (empty($courses)): ?>
        <p class="text-center text-muted">هنوز دوره‌ای منتشر نشده است.</p>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($courses as $course): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <?php if ($course['image']): ?>
                            <img src="<?php echo htmlspecialchars($course['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($course['title']); ?>">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                            <p class="card-text text-muted flex-grow-1">
                                <?php echo htmlspecialchars(substr($course['description'], 0, 100)) . '...'; ?>
                            </p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between mb-3">
                                    <small class="text-muted"><i class="fas fa-clock me-1"></i><?php echo $course['duration_minutes']; ?> دقیقه</small>
                                    <small class="text-muted"><i class="fas fa-book-open me-1"></i><?php echo $course['total_sessions']; ?> جلسه</small>
                                </div>
                                <?php
                                // چک کنیم آیا قبلاً ثبت‌نام کرده یا نه
                                $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id = ? AND program_id = ?");
                                $stmt_check->execute([$_SESSION['user_id'], $course['id']]);
                                $already_enrolled = $stmt_check->fetchColumn() > 0;
                                ?>
                                <?php if ($already_enrolled): ?>
                                    <a href="course.php?id=<?php echo $course['id']; ?>" class="btn btn-outline-primary w-100">ادامه دوره</a>
                                <?php else: ?>
                                    <form method="post" class="m-0">
                                        <input type="hidden" name="enroll_program_id" value="<?php echo $course['id']; ?>">
                                        <button type="submit" class="btn btn-enroll w-100 text-white">شرکت در دوره</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>