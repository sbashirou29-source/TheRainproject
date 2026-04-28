<?php
/**
 * Super Admin Registration - Gatekeeper System
 * Security Features:
 * - JavaScript prompt verification (key: "el bashire1")
 * - CSS body protection (display: none by default)
 * - Single registration enforcement (checks if admin already exists)
 * - Prepared statements for SQL injection prevention
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'confi.php';

// ============= CRITICAL: Check if Super Admin Already Exists =============
$adminExists = false;
try {
    $checkStmt = $pdo->prepare("SELECT COUNT(*) as count FROM admins");
    $checkStmt->execute();
    $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
    $adminExists = ($result['count'] > 0);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

$message = "";
$messageType = "info";

// ============= Handle Registration Submission =============
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_admin']) && !$adminExists) {
    // Sanitize inputs
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $region = $_POST['region'] ?? '';
    $office_location = trim($_POST['office_location'] ?? '');

    // Validate inputs
    if (empty($name) || empty($username) || empty($password) || empty($region) || empty($office_location)) {
        $message = "All fields are required.";
        $messageType = "danger";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
        $messageType = "danger";
    } else {
        try {
            // Hash password with BCRYPT
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

            // Insert Super Admin with id=1 and role='super_admin'
            $stmt = $pdo->prepare(
                "INSERT INTO admins (id, name, username, password, role, region, office_location, created_at) 
                 VALUES (1, :name, :username, :password, 'super_admin', :region, :office_location, NOW())"
            );

            $stmt->execute([
                ':name' => $name,
                ':username' => $username,
                ':password' => $hashedPassword,
                ':region' => $region,
                ':office_location' => $office_location
            ]);

            $message = "✅ Super Admin registered successfully! Redirecting to login...";
            $messageType = "success";

            // Redirect after 2 seconds
            header("refresh:2;url=login.php");
        } catch (PDOException $e) {
            // Check for duplicate entry errors
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $message = "Username already exists. Please choose another.";
            } else {
                $message = "Error: " . $e->getMessage();
            }
            $messageType = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Registration - Apex Home Finder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS Protection: Hide body by default */
        body {
            display: none;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-container {
            width: 100%;
            max-width: 450px;
        }

        .register-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            padding: 40px;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .register-header p {
            color: #718096;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 14px;
            display: block;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 10px 14px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .form-select {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 10px 14px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            border: none;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #718096;
            font-size: 14px;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: #764ba2;
        }

        .alert-warning {
            background-color: #fef5e7;
            border-color: #f9e79f;
            color: #7d6608;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .security-badge {
            display: inline-block;
            background: #e6f2ff;
            color: #0066cc;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="register-card">
        <div class="register-header">
            <h1><i class="fas fa-lock me-2" style="color: #667eea;"></i>Super Admin Registration</h1>
            <p>Secure one-time setup for system administrator</p>
        </div>

        <div class="security-badge">
            <i class="fas fa-shield-alt"></i> Password Protected Registration
        </div>

        <?php if ($adminExists): ?>
            <!-- Admin Already Exists -->
            <div class="alert alert-warning">
                <h5 class="alert-heading"><i class="fas fa-info-circle me-2"></i>System Initialized</h5>
                <p>A Super Admin account has already been registered. This is a one-time registration system.</p>
                <hr style="margin: 10px 0;">
                <p class="mb-0"><strong>Next Step:</strong> Please proceed to login with your credentials.</p>
            </div>
            <a href="login.php" class="btn btn-primary w-100" style="border-radius: 8px; padding: 12px; font-weight: 600;">
                <i class="fas fa-sign-in-alt me-2"></i> Go to Login
            </a>
        <?php else: ?>
            <!-- Registration Form -->
            <?php if ($message): ?>
                <div class="alert alert-<?= $messageType ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="registerForm">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="e.g., El Bashire" required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="e.g., admin_user" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Min 8 characters" required minlength="8">
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-lightbulb me-1"></i> Use a strong password with uppercase, lowercase, numbers, and symbols.
                    </small>
                </div>

                <div class="form-group">
                    <label for="region">Region</label>
                    <select id="region" name="region" class="form-select" required>
                        <option value="">-- Select Region --</option>
                        <option value="Northwest">Northwest</option>
                        <option value="Littoral">Littoral</option>
                        <option value="Centre">Centre</option>
                        <option value="Southwest">Southwest</option>
                        <option value="West">West</option>
                        <option value="South">South</option>
                        <option value="East">East</option>
                        <option value="North">North</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="office_location">Office Location</label>
                    <input type="text" id="office_location" name="office_location" class="form-control" placeholder="Street address or building name" required>
                </div>

                <button type="submit" name="register_admin" class="btn-register">
                    <i class="fas fa-user-check me-2"></i> Register Super Admin
                </button>

                <div class="login-link">
                    Already have an account? <a href="login.php">Sign in here</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<!-- JavaScript: Security Gate Verification -->
<script>
(function() {
    // Prompt user for access key
    const accessKey = prompt("🔐 Enter the registration key to proceed:");

    // Allowed key
    const ALLOWED_KEY = "el bashire1";

    if (accessKey === ALLOWED_KEY) {
        // ✅ Correct key: Show the page
        document.body.style.display = 'flex';
    } else {
        // ❌ Wrong key: Redirect to login
        alert("❌ Invalid registration key. Access denied.");
        window.location.href = 'login.php';
    }
})();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
