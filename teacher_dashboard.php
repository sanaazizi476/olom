<?php
session_start();
require_once 'config/connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}

$pdo = getPDO();

// آمار ساده
$quizCount = $pdo->query("SELECT COUNT(*) FROM quizzes WHERE created_by = " . $_SESSION['user_id'])->fetchColumn();
$questionCount = $pdo->query("SELECT COUNT(*) FROM user_questions WHERE answered_by = " . $_SESSION['user_id'])->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>داشبورد معلم | علوم‌بازی</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.0/dist/css/vazirmatn.min.css" rel="stylesheet">
    <style>
        :root { --primary: #ec4899; --primary-dark: #db2777; }
        body { font-family: 'Vazirmatn', sans-serif; background: #fff0f8; }
    </style>
</head>
<body class="p-4">

<div class="container">
    <h1 class="text-center text-primary mb-5">خوش آمدی معلم <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</h1>

    <div class="row g-4">
        <!-- کارت ساخت کوئیز -->
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>ساخت کوئیز جدید</h5>
                    <a href="quiz/create.php" class="btn btn-primary mt-3">ایجاد کوئیز</a>
                </div>
            </div>
        </div>

        <!-- کارت پاسخ به سوالات -->
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>سوالات دانش‌آموزان</h5>
                    <span class="badge bg-warning"><?php echo $questionCount; ?> سوال بی‌پاسخ</span>
                    <a href="questions/index.php" class="btn btn-primary mt-3">مشاهده و پاسخ</a>
                </div>
            </div>
        </div>

        <!-- کارت نوشتن پست بلاگ -->
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>نوشتن پست جدید</h5>
                    <a href="blog/create.php" class="btn btn-primary mt-3">نوشتن بلاگ</a>
                </div>
            </div>
        </div>
    </div>

    <h3 class="mt-5">کوئیزهای ساخته‌شده توسط شما</h3>
    <!-- لیست کوئیزها رو اینجا بذار (بعداً کامل می‌کنیم) -->
</div>

</body>
</html>