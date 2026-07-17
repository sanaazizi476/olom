<?php
session_start();
require_once 'config/connection.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','teacher'])) {
    header("Location: ../../login.php");
    exit;
}

$pdo = getPDO();
$errors = [];
$success = false;

$title = $description = $grade = $subject = $duration = $total_questions = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title          = trim($_POST['title'] ?? '');
    $description    = trim($_POST['description'] ?? '');
    $grade_level    = trim($_POST['grade_level'] ?? '');
    $subject        = $_POST['subject'] ?? '';
    $duration       = (int)($_POST['duration_minutes'] ?? 20);
    $total_questions = (int)($_POST['total_questions'] ?? 0);

    if (empty($title)) $errors[] = "عنوان کوئیز الزامی است";
    if ($total_questions < 1) $errors[] = "حداقل یک سوال لازم است";
    if (!in_array($subject, ['زیست','شیمی','فیزیک','علوم زمین','عمومی'])) $errors[] = "رشته نامعتبر";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO quizzes (title, description, grade_level, subject, duration_minutes, total_questions, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $title,
                $description,
                $grade_level,
                $subject,
                $duration,
                $total_questions,
                $_SESSION['user_id']
            ]);

            $success = true;
            // می‌تونی اینجا به صفحه اضافه کردن سوالات هدایت کنی
            // header("Location: add_questions.php?id=" . $pdo->lastInsertId());
        } catch (PDOException $e) {
            $errors[] = "خطا: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ایجاد کوئیز جدید - پنل ادمین</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.0/dist/css/vazirmatn.min.css" rel="stylesheet">
    <style>
        :root { --primary: #ec4899; --primary-dark: #db2777; }
        body { font-family: 'Vazirmatn', sans-serif; background: #fff0f8; }
        .card { border-radius: 16px; box-shadow: 0 8px 30px rgba(236,72,153,0.15); }
    </style>
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4 text-center text-primary">ساخت کوئیز جدید</h2>

    <?php if ($success): ?>
        <div class="alert alert-success">کوئیز با موفقیت ایجاد شد!</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card p-4">
        <form method="post">
            <div class="mb-3">
                <label class="form-label fw-bold">عنوان کوئیز <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($title) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">توضیحات کوئیز</label>
                <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($description) ?></textarea>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">پایه تحصیلی</label>
                    <input type="text" name="grade_level" class="form-control" placeholder="مثال: سوم ابتدایی" value="<?= htmlspecialchars($grade_level) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">رشته / موضوع <span class="text-danger">*</span></label>
                    <select name="subject" class="form-select" required>
                        <option value="">انتخاب کنید</option>
                        <option value="زیست" <?= $subject==='زیست'?'selected':'' ?>>زیست‌شناسی</option>
                        <option value="شیمی" <?= $subject==='شیمی'?'selected':'' ?>>شیمی</option>
                        <option value="فیزیک" <?= $subject==='فیزیک'?'selected':'' ?>>فیزیک</option>
                        <option value="علوم زمین" <?= $subject==='علوم زمین'?'selected':'' ?>>علوم زمین</option>
                        <option value="عمومی" <?= $subject==='عمومی'?'selected':'' ?>>عمومی</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mt-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">مدت زمان (دقیقه)</label>
                    <input type="number" name="duration_minutes" class="form-control" min="5" value="<?= $duration ?: 20 ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">تعداد سوالات <span class="text-danger">*</span></label>
                    <input type="number" name="total_questions" class="form-control" min="1" required value="<?= $total_questions ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-primary px-5 py-3 mt-4">ایجاد کوئیز</button>
        </form>
    </div>
</div>

</body>
</html>