<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    if ($role == 'admin') header('Location: /admin/dashboard.php');
    elseif ($role == 'mentor') header('Location: /mentor/dashboard.php');
    else header('Location: /intern/dashboard.php');
    exit();
}
require_once 'includes/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && hash('sha256', $password) === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        if ($user['role'] == 'admin') header('Location: /admin/dashboard.php');
        elseif ($user['role'] == 'mentor') header('Location: /mentor/dashboard.php');
        else header('Location: /intern/dashboard.php');
        exit();
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IAPT Login</title>
    <link href="/assets/style.css" rel="stylesheet">
    <style>
        body, html {
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background: linear-gradient(120deg, #f4f6fb 0%, #e0e7ef 100%);
            font-family: 'Segoe UI', 'Arial', sans-serif;
        }
        .login-bg {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: #fff;
            border-radius: 1.5rem;
            box-shadow: 0 6px 32px rgba(59,130,246,0.10);
            padding: 2.5rem 2.2rem 2rem 2.2rem;
            max-width: 370px;
            width: 100%;
            margin: 2rem auto;
            transform: translateY(0);
            transition: all 0.3s ease;
            animation: slideIn 0.6s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 40px rgba(59,130,246,0.15);
        }
        
        .login-title {
            font-size: 2.2rem;
            font-weight: bold;
            text-align: center;
            color: #3b82f6;
            margin-bottom: 1.5rem;
            letter-spacing: 1px;
        }
        .alert {
            background: linear-gradient(90deg, #ff512f 0%, #dd2476 100%);
            color: #fff;
            padding: 0.75rem 1rem;
            border-radius: 0.7rem;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: 500;
            animation: shake 0.2s 2;
        }
        @keyframes shake {
            0% { transform: translateX(0);}
            25% { transform: translateX(-5px);}
            50% { transform: translateX(5px);}
            75% { transform: translateX(-5px);}
            100% { transform: translateX(0);}
        }
        .form-label {
            font-weight: 600;
            color: #222;
            margin-bottom: 0.3rem;
            display: block;
        }
        .form-input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 1rem;
            outline: none;
            font-size: 1rem;
            margin-bottom: 1.2rem;
            background: #f9fafb;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        .form-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: #fff;
            transform: translateY(-2px);
        }
        .form-input:hover {
            border-color: #cbd5e1;
        }
        .btn, .login-btn {
            width: 100%;
            padding: 0.9rem;
            border: none;
            border-radius: 1rem;
            background: linear-gradient(90deg, #3b82f6 0%, #06b6d4 100%);
            color: #fff;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px 0 rgba(59,130,246,0.08);
            position: relative;
            overflow: hidden;
        }
        .btn:hover, .login-btn:hover, .btn:focus, .login-btn:focus {
            background: linear-gradient(90deg, #2563eb 0%, #0ea5e9 100%);
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 6px 20px 0 rgba(59,130,246,0.25);
        }
        .btn:active, .login-btn:active {
            transform: translateY(0) scale(0.98);
        }
        .login-footer {
            margin-top: 1.5rem;
            text-align: center;
            color: #888;
            font-size: 0.97rem;
        }
        @media (max-width: 500px) {
            .login-container {
                padding: 1.5rem 1rem 1.2rem 1rem;
                border-radius: 1.2rem;
                max-width: 340px;
            }
            .login-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-bg">
        <section class="login-container">
            <div class="login-title">IAPT Login</div>
            <?php if ($error): ?>
                <div class="alert"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="post" autocomplete="off">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" name="username" class="form-input" required autofocus>
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-input" required>
                <button class="login-btn" type="submit">Login</button>
            </form>
            <div class="login-footer">
                <small>Admin, Mentor, and Intern use their credentials.</small>
            </div>
        </section>
    </div>
</body>
</html>
