<?php
session_start();
require_once '../../config/connection.php'; // مسیر رو تنظیم کن

// فقط ادمین
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$pdo = getPDO();
$errors = [];
$success = false;
$title = $content = $excerpt = $featured_image = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $status  = $_POST['status'] ?? 'draft';

    if (empty($title)) $errors[] = "عنوان الزامی است";
    if (empty($content)) $errors[] = "محتوا الزامی است";

    // آپلود عکس (اختیاری)
    if (!empty($_FILES['featured_image']['name'])) {
        $uploadDir = '../../uploads/blog/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $fileName = time() . '_' . basename($_FILES['featured_image']['name']);
        $target   = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $target)) {
            $featured_image = '/uploads/blog/' . $fileName;
        } else {
            $errors[] = "آپلود عکس با مشکل مواجه شد";
        }
    }

    if (empty($errors)) {
        try {
            $slug = strtolower(str_replace(' ', '-', $title));
            $slug = preg_replace('/[^A-Za-z0-9\-]/', '', $slug);

            $stmt = $pdo->prepare("
                INSERT INTO blog_posts (title, slug, content, excerpt, featured_image, author_id, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $_SESSION['user_id'], $status]);

            $success = true;
        } catch (PDOException $e) {
            $errors[] = "خطا در ذخیره پست: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ایجاد پست جدید - پنل ادمین</title>
    <!-- لینک‌های بوت‌استرپ و فونت وزیری و ... -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.0/dist/css/vazirmatn.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #ec4899;
            --primary-dark: #db2777;
        }
        body { font-family: 'Vazirmatn', sans-serif; background: #fff0f8; }
        .card { border-radius: 16px; box-shadow: 0 8px 30px rgba(236,72,153,0.15); }
        .btn-primary { background: var(--primary); border: none; }
        .btn-primary:hover { background: var(--primary-dark); }
    </style>
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4 text-center text-primary">ایجاد پست جدید بلاگ</h2>

    <?php if ($success): ?>
        <div class="alert alert-success">پست با موفقیت ثبت شد!</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card p-4">
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-bold">عنوان پست <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($title) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">خلاصه کوتاه (Excerpt)</label>
                <textarea name="excerpt" class="form-control" rows="3"><?= htmlspecialchars($excerpt) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">محتوای اصلی پست <span class="text-danger">*</span></label>
                <textarea name="content" class="form-control" rows="12" required><?= htmlspecialchars($content) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">عکس اصلی پست</label>
                <input type="file" name="featured_image" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">وضعیت</label>
                <select name="status" class="form-select">
                    <option value="draft">پیش‌نویس</option>
                    <option value="published" selected>منتشر شده</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary px-5 py-3">ثبت پست</button>
        </form>
    </div>
</div>

</body>
</html>