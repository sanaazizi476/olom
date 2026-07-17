<?php
require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'connection.php';

echo "<h2>تست اتصال به دیتابیس</h2>";

try {
    $pdo = getPDO();
    echo "<div style='color:green; font-size:20px;'>اتصال موفق بود! 🎉</div><br>";

    // چک تعداد کاربران
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $count = $stmt->fetchColumn();
    echo "تعداد کاربران در جدول users: <strong>$count</strong><br>";

    // چک وجود جدول
    $tables = $pdo->query("SHOW TABLES LIKE 'users'")->rowCount();
    echo $tables > 0 ? "جدول users وجود دارد" : "جدول users وجود ندارد!";

} catch (Exception $e) {
    echo "<div style='color:red; font-size:20px;'>خطا: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>