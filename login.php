<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'confi.php';

$error = "";

if (isset($_POST['login'])) {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$user]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($pass, $admin['password'])) {
            // REQUIRED: Set the key expected by isAdmin() in confi.php
            $_SESSION['admin_logged_in'] = true; 
            
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['role'] = $admin['role'];
            $_SESSION['region'] = $admin['region'];

            header("Location: Dashboard.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Bamenda Estates | Secure Login</title>
    <script src="https://tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cloudflare.com">
    <style>
        @import url('https://googleapis.com');
        
        :root {
            --brand: #DD183B;
            --brand-light: #fff5f6;
            --bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            background-image: radial-gradient(circle at 20% 20%, rgba(221, 24, 59, 0.05) 0%, transparent 40%),
                              radial-gradient(circle at 80% 80%, rgba(221, 24, 59, 0.05) 0%, transparent 40%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            width: 100%;
            max-width: 400px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(221, 24, 59, 0.1);
            padding: 40px 30px;
            text-align: center;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: all 0.3s;
        }

        .input-style {
            width: 85%;
            padding: 14px 14px 14px 45px;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            font-size: 15px;
            outline: none;
            transition: all 0.3s;
            background: white;
        }

        .input-style:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 4px rgba(221, 24, 59, 0.08);
        }

        .input-style:focus + i {
            color: var(--brand);
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: var(--brand);
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(221, 24, 59, 0.3);
            background: #c21533;
        }

        .error-shake {
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-red-50 rounded-2xl mb-6">
            <i class="fas fa-building-shield text-3xl text-[#DD183B]"></i>
        </div>

        <h1 class="text-2xl font-extrabold text-gray-800 mb-2">Apex Home Finder</h1>
        <p class="text-gray-400 text-sm mb-8">Admin Control Portal</p>

        <?php if($error): ?>
            <div class="bg-red-50 text-red-600 text-xs font-bold p-3 rounded-xl mb-6 border border-red-100 flex items-center gap-2">
                <i class="fas fa-circle-exclamation"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" class="input-style" required>
                <i class="fas fa-user"></i>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password" class="input-style" required>
                <i class="fas fa-lock"></i>
            </div>

            <button type="submit" name="login" class="btn-login">
                Sign In to Portal
            </button>
        </form>

        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
            <p style="color: #94a3b8; font-size: 13px; margin-bottom: 10px;">
                First-time setup?
            </p>
            <a href="register.php" style="display: inline-block; width: 100%; padding: 12px 16px; background: #f1f5f9; color: var(--brand); border: 1.5px solid #e2e8f0; border-radius: 14px; text-decoration: none; font-weight: 600; font-size: 14px; transition: all 0.3s; text-align: center;">
                <i class="fas fa-user-shield me-2"></i> Register Super Admin
            </a>
            <style>
                a[href="register.php"]:hover {
                    background: #e2e8f0;
                    border-color: var(--brand);
                }
            </style>
        </div>

        <p class="mt-8 text-[11px] text-gray-400 uppercase tracking-widest font-bold">
            &copy; 2026 Secure Access System
        </p>
    </div>

</body>
</html>

