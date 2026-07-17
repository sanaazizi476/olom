<?php
// شروع جلسه (حتی اگر فقط برای destroy لازم باشد)
session_start();

require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'connection.php';
// پاک کردن تمام متغیرهای جلسه (اختیاری اما توصیه می‌شود)
$_SESSION = array();

// اگر از cookie جلسه استفاده می‌شود، آن را هم invalidate کنیم
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,           // زمان گذشته → cookie منقضی شود
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// نابود کردن جلسه
session_destroy();

// هدایت به صفحه ورود (یا صفحه اصلی)
header("Location: login.php");
exit();