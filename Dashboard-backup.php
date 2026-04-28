


<?php
session_start();

// 1. Authentication Check
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'confi.php';

// 3. Get Admin Info
$admin_id = $_SESSION['admin_id'];
$query = $conn->prepare("SELECT * FROM admins WHERE id = ?");
$query->bind_param('i', $admin_id);
$query->execute();
$result = $query->get_result();
$admin = $result ? $result->fetch_assoc() : null;

// Handle case where session exists but admin was deleted from DB
if (!$admin) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// 4. Get unread notifications count (Fixed to use 'status' column from your SQL)
$notif_res = $conn->query("SELECT COUNT(*) as count FROM notifications WHERE status = 'unread'");
$notif_count = ($notif_res) ? $notif_res->fetch_assoc()['count'] : 0;

// 5. Handle page routing
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard_home';
$allowed_pages = [
    'add-admin', 'agent', 'analysis', 'dashboard_home', 
    'demand-request', 'listedproperty', 'map_section', 
    'notifications', 'requested_properties', 'settings'
];

if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard_home';
}

// 6. Handle Settings Persistence (Theme/Lang)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['theme'])) $_SESSION['theme'] = $_POST['theme'];
    if (isset($_POST['lang'])) $_SESSION['lang'] = $_POST['lang'];
    header("Location: ?page=$page");
    exit;
}

$theme = $_SESSION['theme'] ?? 'light';
$lang = $_SESSION['lang'] ?? 'en';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" data-bs-theme="<?php echo $theme; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apex Home Finder - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        :root { --sidebar-width: 260px; }
        body { overflow-x: hidden; background-color: var(--bs-body-bg); }
        
        .header { 
            position: fixed; top: 0; left: 0; width: 100%; height: 70px; 
            background: var(--bs-body-bg); border-bottom: 1px solid rgba(0,0,0,0.1); 
            z-index: 1030; display: flex; justify-content: space-between; align-items: center; padding: 0 20px; 
        }

        .sidebar { 
            width: var(--sidebar-width); height: 100vh; position: fixed; 
            top: 70px; left: 0; background: #212529; color: white; 
            padding-top: 20px; z-index: 1000; transition: all 0.3s; 
        }
        
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 12px 20px; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background: #343a40; color: #fff; border-left-color: #0d6efd; }
        
        .main-content { 
            margin-left: var(--sidebar-width); padding: 30px; margin-top: 70px; 
            min-height: calc(100vh - 70px); transition: all 0.3s; 
        }

        .logo-img { height: 40px; margin-right: 10px; }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
            .sidebar.show { transform: translateX(0); }
        }

        /* Dark Mode Specifics */
        [data-bs-theme="dark"] .header { border-bottom-color: #444; }
    </style>
</head>
<body>

    <!-- Header Navigation -->
    <nav class="header shadow-sm" style="background-color: #502d58; color: #ffffff; border-bottom: 1px solid #4a3f4c;">
    <div class="d-flex align-items-center">
        <button class="btn d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" style="color: #ffffff;">
            <i class="fas fa-bars"></i>
        </button>
        <!-- Logo remains stable -->
        <img src="img/Logo.png" alt="Apex Logo" class="logo-img">
        <span class="fw-bold fs-4 d-none d-sm-inline" style="color: #ffffff;">Apex Home Finder</span>
    </div>

    <div class="d-flex align-items-center">
        <!-- Admin text changed from text-muted to white for visibility -->
        <span class="me-3 d-none d-md-block" style="color: rgba(255,255,255,0.8);">
            Admin: <strong style="color: #ffffff;"><?php echo htmlspecialchars($admin['name']); ?></strong>
        </span>
        
        <!-- Notifications Bell -->
        <a href="?page=notifications" class="btn btn-light position-relative me-2" style="background: rgba(255,255,255,0.1); border: none; color: #ffffff;">
            <i class="fas fa-bell"></i>
            <?php if ($notif_count > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?php echo $notif_count; ?>
                </span>
            <?php endif; ?>
        </a>
        
        <a href="logout.php" class="btn btn-outline-danger btn-sm" style="border-color: #ff4d4d; color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>


    <!-- Sidebar for Desktop -->
    <aside class="sidebar d-none d-lg-block">
        <div class="px-6 mb-4 text-center">
    <!-- Inline style added: font-size: 15px; -->
    <div class="badge bg-primary text-wrap mb-2" style="font-size: 15px; padding: 10px 15px;">
        Region: <?php echo $admin['region']; ?>
    </div>
</div>
        <a href="?page=dashboard_home" class="<?php echo $page=='dashboard_home'?'active':''; ?>"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
        <a href="?page=add-admin" class="<?php echo $page=='add-admin'?'active':''; ?>"><i class="fas fa-user-shield me-2"></i> Admins</a>
        <a href="?page=agent" class="<?php echo $page=='agent'?'active':''; ?>"><i class="fas fa-users me-2"></i> Agents</a>
        <a href="?page=listedproperty" class="<?php echo $page=='listedproperty'?'active':''; ?>"><i class="fas fa-building me-2"></i> Properties</a>
        <a href="?page=requested_properties" class="<?php echo $page=='requestedproperty'?'active':''; ?>"><i class="fas fa-building me-2"></i> requested property</a>
        <a href="?page=analysis" class="<?php echo $page=='analysis'?'active':''; ?>"><i class="fas fa-chart-bar me-2"></i> Analysis</a>
        <a href="?page=map_section" class="<?php echo $page=='map_section'?'active':''; ?>"><i class="fas fa-map-marked-alt me-2"></i> Live Map</a>
        <a href="?page=demand-request" class="<?php echo $page=='demand-request'?'active':''; ?>"><i class="fas fa-envelope-open-text me-2"></i> Demands</a>
        <a href="?page=demand-request" class="<?php echo $page=='demand-request'?'active':''; ?>"><i class="fas fa-envelope-open-text me-2"></i> Demands</a>
        <a href="?page=settings" class="<?php echo $page=='settings'?'active':''; ?>"><i class="fas fa-sliders-h me-2"></i> Settings</a>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar" style="background-color: #212529; border-right: 1px solid #333;">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    
    <!-- Added h-100 to ensure background fills the entire height -->
    <div class="offcanvas-body p-0 h-100" style="background-color: #212529;">
        <div class="list-group list-group-flush h-100">
            <!-- Consistent Styling: font-size 18px and padding 15px -->
            <a href="?page=dashboard_home" class="list-group-item list-group-item-action text-white border-0" style="background-color: #212529; font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-home me-3"></i> Dashboard
            </a>
            
            <a href="?page=add-admin" class="list-group-item list-group-item-action text-white border-0" style="background-color: #212529; font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-user-shield me-3"></i> Admin
            </a>
            
            <a href="?page=agent" class="list-group-item list-group-item-action text-white border-0" style="background-color: #212529; font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-users me-3"></i> Agents
            </a>
            
            <a href="?page=listedproperty" class="list-group-item list-group-item-action text-white border-0" style="background-color: #212529; font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-building me-3"></i> Properties
            </a>

             <a href="?page=requestedproperty" class="list-group-item list-group-item-action text-white border-0" style="background-color: #212529; font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-building me-3"></i> requested property
            </a>

            <a href="?page=analysis" class="list-group-item list-group-item-action text-white border-0" style="background-color: #212529; font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-chart-bar me-3"></i> Analysis
            </a>
            
            <a href="?page=map_section" class="list-group-item list-group-item-action text-white border-0" style="background-color: #212529; font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-map-marked-alt me-3"></i> Live Map
            </a>
            
            <a href="?page=demand-request" class="list-group-item list-group-item-action text-white border-0" style="background-color: #212529; font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-envelope-open-text me-3"></i> Demands
            </a>
            
            <a href="?page=settings" class="list-group-item list-group-item-action text-white border-0" style="background-color: #212529; font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-sliders-h me-3"></i> Settings
            </a>
            
            <!-- Logout aligned at same size with red text -->
            <a href="logout.php" class="list-group-item list-group-item-action border-0" style="background-color: #212529; font-size: 18px; padding: 18px 25px; color: #ff4d4d !important;">
                <i class="fas fa-sign-out-alt me-3"></i> Logout
            </a>
        </div>
    </div>
</div>

</div>

    </div>

    <!-- Main Dynamic Content -->
    <main class="main-content">
        <div class="container-fluid">
            <?php 
                $file = $page . '.php';
                if (file_exists($file)) {
                    include($file);
                } else {
                    echo "<div class='alert alert-danger'>Module '$page' not found.</div>";
                }
            ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
