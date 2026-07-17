<?php
/**
 * register_action.php - پردازش ثبت‌نام کاربر
 */

session_start();

// مسیر درست و تضمینی
require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'connection.php';

// اگر قبلاً لاگین کرده، مستقیم به داشبورد ببر
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    $role = strtolower($_SESSION['role']);
    switch ($role) {
        case 'admin':   header("Location: admin_dashboard.php");   break;
        case 'teacher': header("Location: teacher_dashboard.php"); break;
        default:        header("Location: student_dashboard.php"); break;
    }
    exit;
}

$pdo = getPDO();

function redirectWithError($code) {
    header("Location: register.php?error=$code");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithError(4);
}

// چک CSRF
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
    redirectWithError(10);
}

// ورودی‌ها
$full_name = trim($_POST['full_name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$confirm   = $_POST['password_confirm'] ?? '';
$role      = $_POST['role'] ?? '';

// اعتبارسنجی
if (empty($full_name) || empty($email) || empty($password) || empty($role)) {
    redirectWithError(3);
}

if (strlen($password) < 8) {
    redirectWithError(1);
}

if ($password !== $confirm) {
    redirectWithError(2);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectWithError(6);
}

if (!in_array($role, ['student', 'teacher'])) {
    redirectWithError(11);
}

// جدا کردن نام و فامیل
$name_parts = explode(' ', $full_name, 2);
$first_name = $name_parts[0] ?? $full_name;
$family     = $name_parts[1] ?? '';

try {
    // چک تکراری نبودن ایمیل
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        redirectWithError(1);
    }

    // هش رمز
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // ثبت کاربر
    $stmt = $pdo->prepare("
        INSERT INTO users (name, family, email, password, role, created_at, status)
        VALUES (?, ?, ?, ?, ?, NOW(), 1)
    ");
    $stmt->execute([$first_name, $family, $email, $hashed, $role]);

    // لاگین خودکار
    $userId = $pdo->lastInsertId();
    $_SESSION['user_id']    = $userId;
    $_SESSION['first_name'] = $first_name;
    $_SESSION['role']       = $role;

    // هدایت به داشبورد
    if ($role === 'teacher') {
        header("Location: teacher_dashboard.php?welcome=1");
    } else {
        header("Location: student_dashboard.php?welcome=1");
    }
    exit;

} catch (PDOException $e) {
    // دیباگ: خطای واقعی رو نشون بده
    echo '<div style="direction:rtl; font-family:tahoma; background:#fff0f0; padding:30px; border:3px solid red; border-radius:10px; margin:30px; font-size:18px;">';
    echo '<h2 style="color:red">خطای دیتابیس در ثبت‌نام:</h2>';
    echo '<strong>پیام خطا:</strong> ' . htmlspecialchars($e->getMessage()) . '<br><br>';
    echo '<strong>خط:</strong> ' . $e->getLine() . '<br>';
    echo '<strong>فایل:</strong> ' . htmlspecialchars($e->getFile()) . '<br><br>';
    echo '<strong>ردیف کامل:</strong><pre style="background:#f8d7da; padding:15px; border-radius:8px; direction:ltr; text-align:left;">' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    echo '</div>';
    exit;
}