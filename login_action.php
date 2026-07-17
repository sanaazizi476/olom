<?php
/**
 * login_action.php - پردازش ورود کاربر
 */

session_start();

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

require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'connection.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php?error=4"); // روش غیرمجاز
    exit;
}

// ورودی‌ها رو بگیر و تمیز کن
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// اعتبارسنجی ساده سمت سرور
if (empty($email) || empty($password)) {
    header("Location: login.php?error=3"); // فیلد خالی
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: login.php?error=6"); // ایمیل نامعتبر
    exit;
}

// چک CSRF (خیلی مهم برای امنیت)
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
    header("Location: login.php?error=10"); // CSRF نامعتبر
    exit;
}

$pdo = getPDO();

try {
    $stmt = $pdo->prepare("
        SELECT id, name, role, password 
        FROM users 
        WHERE email = ? AND status = 1 
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // جلوگیری از session fixation
        session_regenerate_id(true);

        // ست کردن سشن‌ها
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['first_name'] = $user['name'];
        $_SESSION['role']       = $user['role'];

        // آپدیت زمان آخرین ورود (اختیاری اما مفید)
        $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")
            ->execute([$user['id']]);

        // هدایت بر اساس نقش
        $role = strtolower($user['role']);
        switch ($role) {
            case 'admin':
                header("Location: admin_dashboard.php?welcome=1");
                break;
            case 'teacher':
                header("Location: teacher_dashboard.php?welcome=1");
                break;
            default:
                header("Location: student_dashboard.php?welcome=1");
                break;
        }
        exit;
    } else {
        // ایمیل پیدا نشد یا رمز اشتباه
        header("Location: login.php?error=1");
        exit;
    }
} catch (PDOException $e) {
    // فقط در محیط توسعه خطا نشون بده
    if (isset($_ENV['APP_DEBUG']) && $_ENV['APP_DEBUG'] === 'true') {
        die("خطای دیتابیس در ورود: " . htmlspecialchars($e->getMessage()));
    }

    // در محیط واقعی فقط لاگ کن و پیام کاربرپسند بده
    error_log("Login PDO Error: " . $e->getMessage());
    header("Location: login.php?error=7"); // خطای عمومی
    exit;
}