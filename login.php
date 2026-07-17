<?php
session_start();
require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'connection.php';
// تولید توکن CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// اگر لاگین کرده باشد، هدایت شود
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    $role = strtolower($_SESSION['role']);
    switch ($role) {
        case 'teacher': header("Location: teacher_dashboard.php"); break;
        case 'admin':   header("Location: admin_dashboard.php");   break;
        default:        header("Location: student_dashboard.php"); break;
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود | علوم‌بازی</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --bg-start: #fce7f3;
            --bg-end: #f9a8d4;
            --card-bg: rgba(255, 255, 255, 0.97);
            --accent: #ec4899;
            --accent-dark: #db2777;
            --accent-glow: rgba(236, 72, 153, 0.28);
            --text: #831843;
            --muted: #9d174d;
            --error: #e11d48;
            --success: #10b981;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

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

        .login-container {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(236, 72, 153, 0.22);
            padding: 3rem 2.5rem;
            width: 100%;
            max-width: 440px;
            opacity: 0;
            transform: translateY(40px);
            animation: slideUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes slideUp {
            to { opacity:1; transform:translateY(0); }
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
            padding: 0.9rem 1.2rem;
            border-radius: 12px;
            margin-bottom: 1.8rem;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            animation: fadeIn 0.6s ease-out;
        }

        .success-message {
            background: rgba(16, 185, 129, 0.12);
            color: var(--success);
        }

        .error-message {
            background: rgba(225, 29, 72, 0.12);
            color: var(--error);
        }

        @keyframes fadeIn {
            from { opacity:0; transform:translateY(-12px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .form-group {
            margin-bottom: 1.6rem;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp 0.7s ease-out forwards;
            animation-delay: calc(var(--delay) * 0.15s);
        }

        @keyframes fadeUp {
            to { opacity:1; transform:translateY(0); }
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text);
            font-size: 0.95rem;
        }

        input {
            width: 100%;
            padding: 1rem 1.3rem;
            border: 1.5px solid #fecdd3;
            border-radius: 14px;
            font-size: 1.02rem;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.75);
        }

        input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--accent-glow);
            transform: scale(1.02);
        }

        .btn-login {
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
            box-shadow: 0 8px 24px rgba(236, 72, 153, 0.35);
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            transform: translateY(-4px) scale(1.04);
            box-shadow: 0 16px 40px rgba(236, 72, 153, 0.5);
        }

        .btn-login:active {
            transform: translateY(-2px) scale(0.98);
        }

        .register-link {
            text-align: center;
            color: var(--muted);
            font-size: 1rem;
        }

        .register-link a {
            color: var(--accent-dark);
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
            color: var(--accent);
        }
    </style>
</head>
<body>

    <div class="login-container">

        <h2>علوم‌بازی</h2>
        <p class="subtitle">خوش برگشتی! 🌸</p>

        <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                با موفقیت خارج شدید
            </div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?php
                switch ($_GET['error']) {
                    case 1:  echo "ایمیل یا رمز عبور اشتباه است"; break;
                    case 3:  echo "لطفاً همه فیلدها را پر کنید"; break;
                    case 6:  echo "فرمت ایمیل نامعتبر است"; break;
                    default: echo "مشکلی پیش آمده، لطفاً دوباره تلاش کنید"; break;
                }
                ?>
            </div>
        <?php endif; ?>

        <form action="login_action.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <div class="form-group" style="--delay:1">
                <label>ایمیل</label>
                <input type="email" name="email" placeholder="name@example.com" required autocomplete="email">
            </div>

            <div class="form-group" style="--delay:2">
                <label>رمز عبور</label>
                <input type="password" name="password" placeholder="رمز عبور" required autocomplete="current-password">
            </div>

            <button type="submit" class="btn-login">
                ورود به حساب
            </button>
        </form>

        <div class="register-link mt-3">
            حساب نداری؟ <a href="register.php">همین حالا ثبت‌نام کن</a>
        </div>

    </div>

</body>
</html>