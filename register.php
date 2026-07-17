<?php
session_start();

// اگر قبلاً لاگین کرده، هدایت به داشبورد مناسب
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    $role = strtolower($_SESSION['role']);
    switch ($role) {
        case 'teacher':
            header("Location: teacher_dashboard.php");
            break;
        case 'admin':
            header("Location: admin_dashboard.php");
            break;
        default:
            header("Location: student_dashboard.php");
            break;
    }
    exit();
}

// تولید CSRF token اگر وجود نداشته باشد
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت‌نام | علوم‌بازی</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --bg-start: #fda1e1;
            --bg-end: #f4b5c6;
            --card-bg: rgba(255, 255, 255, 0.96);
            --accent: #ff74ce;
            --accent-dark: #ff6ee0;
            --text: #1e293b;
            --muted: #64748b;
            --error: #ef4444;
            --glow: rgba(124, 58, 237, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--bg-start), var(--bg-end));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            color: var(--text);
        }

        .register-container {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.18);
            padding: 3rem 2.5rem;
            width: 100%;
            max-width: 460px;
            opacity: 0;
            transform: translateY(40px);
            animation: slideUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes slideUp {
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            font-size: 2.4rem;
            font-weight: 700;
            color: var(--accent-dark);
            margin-bottom: 0.6rem;
            text-align: center;
        }

        .subtitle {
            color: var(--muted);
            font-size: 1.1rem;
            text-align: center;
            margin-bottom: 2.2rem;
        }

        .success-message, .error-message {
            padding: 1rem 1.2rem;
            border-radius: 12px;
            margin-bottom: 1.8rem;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            animation: fadeIn 0.6s ease-out;
        }

        .success-message {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.15);
            color: var(--error);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-group {
            margin-bottom: 1.6rem;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp 0.7s ease-out forwards;
            animation-delay: calc(var(--delay) * 0.12s);
        }

        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text);
            font-size: 0.95rem;
        }

        input, select {
            width: 100%;
            padding: 1rem 1.3rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            font-size: 1.02rem;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.7);
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--glow);
            transform: scale(1.02);
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%237c3aed' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: left 1rem center;
            background-size: 12px;
            padding-right: 2.8rem;
        }

        .btn-register {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(90deg, var(--accent), var(--accent-dark));
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 1.15rem;
            font-weight: 600;
            cursor: pointer;
            margin: 1.8rem 0 1.4rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 8px 24px rgba(124, 58, 237, 0.3);
        }

        .btn-register:hover {
            transform: translateY(-4px) scale(1.04);
            box-shadow: 0 16px 40px rgba(124, 58, 237, 0.45);
        }

        .login-link {
            text-align: center;
            color: var(--muted);
            font-size: 1rem;
        }

        .login-link a {
            color: var(--accent-dark);
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
            color: var(--accent);
        }
    </style>
</head>
<body>

<div class="register-container">

    <h2>علوم‌بازی</h2>
    <p class="subtitle">به ماجراجویی علمی خوش آمدید!</p>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
            <i class="fas fa-check-circle"></i>
            ثبت‌نام با موفقیت انجام شد! در حال هدایت به داشبورد...
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <?php
            $errors = [
                1  => "این ایمیل قبلاً ثبت شده است",
                2  => "رمز عبورها مطابقت ندارند",
                3  => "لطفاً همه فیلدها را پر کنید",
                4  => "روش ارسال غیرمجاز است",
                6  => "فرمت ایمیل نامعتبر است",
                10 => "مشکل امنیتی فرم (لطفاً صفحه را رفرش کنید)",
                11 => "نقش انتخاب‌شده نامعتبر است",
                7  => "خطای سرور رخ داد، لطفاً دوباره تلاش کنید"
            ];
            echo $errors[$_GET['error']] ?? "خطایی رخ داده است، دوباره تلاش کنید";
            ?>
        </div>
    <?php endif; ?>

    <form action="register_action.php" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

        <div class="form-group" style="--delay: 1">
            <label>نام و نام خانوادگی</label>
            <input type="text" name="full_name" placeholder="مثال: علی رضایی" required>
        </div>

        <div class="form-group" style="--delay: 2">
            <label>ایمیل</label>
            <input type="email" name="email" placeholder="name@example.com" required autocomplete="email">
        </div>

        <div class="form-group" style="--delay: 3">
            <label>رمز عبور</label>
            <input type="password" name="password" placeholder="حداقل ۸ کاراکتر" required>
        </div>

        <div class="form-group" style="--delay: 4">
            <label>تکرار رمز عبور</label>
            <input type="password" name="password_confirm" placeholder="رمز را دوباره وارد کنید" required>
        </div>

        <div class="form-group" style="--delay: 5">
            <label>نقش شما</label>
            <select name="role" required>
                <option value="" disabled selected>انتخاب کنید...</option>
                <option value="student">دانش‌آموز</option>
                <option value="teacher">معلم</option>
            </select>
        </div>

        <button type="submit" class="btn-register">
            ایجاد حساب جدید
        </button>
    </form>

    <div class="login-link mt-4">
        حساب دارید؟ <a href="login.php">ورود کنید</a>
    </div>

</div>

</body>
</html>