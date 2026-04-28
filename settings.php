<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once 'confi.php';
// // 1. Database Connection & Error Handling
// mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
// try {
//     $conn = new mysqli('localhost', 'root', '', 'hfinder');
// } catch (Exception $e) {
//     die('Connection failed: ' . $e->getMessage());
// }

$message = "";

// 2. Handle Settings Updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['theme'])) {
        $_SESSION['theme'] = $_POST['theme'];
        $message = "Theme updated successfully!";
    }
    if (isset($_POST['lang'])) {
        $_SESSION['lang'] = $_POST['lang'];
        $message = "Language updated successfully!";
    }
    
    // Handle New Admin Registration (Super Admin Only)
    if (isset($_POST['register_admin'])) {
        $new_user = trim($_POST['new_username']);
        $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $reg = trim($_POST['region']);
        $loc = trim($_POST['location']);
        
        try {
            $stmt = $conn->prepare("INSERT INTO admins (name, username, password, region, office_location, role) VALUES (?, ?, ?, ?, ?, 'admin')");
            $stmt->bind_param('sssss', $new_user, $new_user, $new_pass, $reg, $loc);
            if ($stmt->execute()) {
                $message = "New admin registered successfully!";
            }
            $stmt->close();
        } catch (Exception $e) {
            $message = "Registration failed: " . $e->getMessage();
        }
    }
}

// 3. Language & Theme Logic
$current_theme = $_SESSION['theme'] ?? 'light';
$current_lang = $_SESSION['lang'] ?? 'en';

$translations = [
    'en' => [
        'title' => 'Settings',
        'theme' => 'Theme',
        'language' => 'Language',
        'light' => 'Light',
        'dark' => 'Dark',
        'english' => 'English',
        'french' => 'French',
        'save' => 'Save Settings',
        'current_theme' => 'Current Theme',
        'current_lang' => 'Current Language',
        'add_admin' => 'Add Admin'
    ],
    'fr' => [
        'title' => 'Paramètres',
        'theme' => 'Thème',
        'language' => 'Langue',
        'light' => 'Clair',
        'dark' => 'Sombre',
        'english' => 'Anglais',
        'french' => 'Français',
        'save' => 'Enregistrer',
        'current_theme' => 'Thème Actuel',
        'current_lang' => 'Langue Actuelle',
        'add_admin' => 'Ajouter Admin'
    ]
];

$t = $translations[$current_lang];

// 4. Fetch Admin Info
$query = $conn->prepare("SELECT * FROM admins WHERE id = ?");
$query->bind_param('i', $_SESSION['admin_id']);
$query->execute();
$admin = $query->get_result()->fetch_assoc();
$is_super = ($admin['role'] === 'super_admin');
?>

<div class="container-fluid mt-4">
    <h2 class="mb-4"><i class="fas fa-cog"></i> <?= $t['title']; ?></h2>

    <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Theme Settings -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white"><h5 class="mb-0"><?= $t['theme']; ?></h5></div>
                <div class="card-body">
                    <p><?= $t['current_theme']; ?>: <strong><?= ucfirst($current_theme); ?></strong></p>
                    <form method="post" class="d-inline">
                        <input type="hidden" name="theme" value="light">
                        <button type="submit" class="btn <?= $current_theme == 'light' ? 'btn-primary' : 'btn-outline-primary' ?>">Light</button>
                    </form>
                    <form method="post" class="d-inline">
                        <input type="hidden" name="theme" value="dark">
                        <button type="submit" class="btn <?= $current_theme == 'dark' ? 'btn-dark' : 'btn-outline-dark' ?>">Dark</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Language Settings -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white"><h5 class="mb-0"><?= $t['language']; ?></h5></div>
                <div class="card-body">
                    <p><?= $t['current_lang']; ?>: <strong><?= $current_lang == 'en' ? $t['english'] : $t['french']; ?></strong></p>
                    <form method="post" class="d-inline">
                        <input type="hidden" name="lang" value="en">
                        <button type="submit" class="btn <?= $current_lang == 'en' ? 'btn-success' : 'btn-outline-success' ?>">English</button>
                    </form>
                    <form method="post" class="d-inline">
                        <input type="hidden" name="lang" value="fr">
                        <button type="submit" class="btn <?= $current_lang == 'fr' ? 'btn-success' : 'btn-outline-success' ?>">Français</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Super Admin User Management -->
    <?php if ($is_super): ?>
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">User Management (Super Admin)</h5>
            <button onclick="toggleAdminForm()" class="btn btn-sm btn-light"><i class="fas fa-user-plus"></i> <?= $t['add_admin'] ?></button>
        </div>
        <div class="card-body" id="adminForm" style="display:none;">
            <form method="POST" class="row g-3">
                <div class="col-md-6"><input type="text" name="new_username" placeholder="Username" class="form-control" required></div>
                <div class="col-md-6"><input type="password" name="new_password" placeholder="Password" class="form-control" required></div>
                <div class="col-md-6"><input type="text" name="region" placeholder="Region" class="form-control" required></div>
                <div class="col-md-6"><input type="text" name="location" placeholder="Location" class="form-control" required></div>
                <div class="col-12"><button type="submit" name="register_admin" class="btn btn-danger w-100">Register Admin</button></div>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function toggleAdminForm() {
    var form = document.getElementById('adminForm');
    form.style.display = (form.style.display === 'none') ? 'block' : 'none';
}
</script>
