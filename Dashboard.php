<?php
// 1. Session & Error Reporting
if (session_status() === PHP_SESSION_NONE) { session_start(); }
ob_start(); // Start output buffering to prevent header errors
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// 2. Database Connection
try {
    $conn = new mysqli('localhost', 'root', '', 'hfinder');
} catch (Exception $e) {
    die('Connection failed: ' . $e->getMessage());
}

// 3. Auth Check
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$admin_id = $_SESSION['admin_id'];
$query = $conn->prepare("SELECT * FROM admins WHERE id = ?");
$query->bind_param('i', $admin_id);
$query->execute();
$admin = $query->get_result()->fetch_assoc();

// 4. Settings Persistence
$theme = $_SESSION['theme'] ?? 'light';
$lang_code = $_SESSION['lang'] ?? 'en';

$translations = [
    'en' => ['dashboard' => 'Dashboard', 'admins' => 'Admins', 'settings' => 'Settings', 'logout' => 'Logout'],
    'fr' => ['dashboard' => 'Tableau de bord', 'admins' => 'Administrateurs', 'settings' => 'Paramètres', 'logout' => 'Déconnexion']
];
$t = $translations[$lang_code];

// 5. Routing
$page = $_GET['page'] ?? 'dashboard_home';
?>
<!DOCTYPE html>
<html lang="<?= $lang_code; ?>" data-bs-theme="<?= $theme; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apex Home Finder - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        :root {
            --brand: #00BFFF;
            --accent: #218D30;
            --muted: #6B7280;
            --card: #87CEEB;
            --bg: #fff7f7;
            --sky: #0ea5e9;
            --violet: #70369D;
            --indigo: #4B369D;
            --rainbow-orange: #FFA500;
            --sidebar-width: 260px;
            --header-height: 70px;
        }
        
        body { 
            background-color: var(--bg); 
            margin: 0; 
            padding: 0; 
            overflow-x: hidden;
        }

        .header { 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: var(--header-height); 
            background-color: var(--brand); 
            color: white; 
            z-index: 1040; 
            display: flex; 
            align-items: center; 
            padding: 0 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .sidebar { 
            width: var(--sidebar-width); 
            height: 100vh; 
            position: fixed; 
            top: var(--header-height); 
            left: 0; 
            background: var(--indigo); 
            z-index: 1000; 
            transition: all 0.3s; 
            overflow-y: auto;
            padding-top: 20px;
        }
        
        .sidebar a { 
            color: rgba(255,255,255,0.8); 
            text-decoration: none; 
            display: block; 
            padding: 15px 20px; 
            border-left: 4px solid transparent; 
            transition: all 0.3s ease;
        }
        
        .sidebar a:hover, 
        .sidebar a.active { 
            background: var(--brand); 
            color: #fff; 
            border-left-color: var(--rainbow-orange); 
        }

        .main-content { 
            margin-left: var(--sidebar-width); 
            margin-top: var(--header-height); 
            padding: 20px; 
            min-height: calc(100vh - var(--header-height)); 
            width: calc(100% - var(--sidebar-width));
            transition: all 0.3s;
            background: var(--bg);
        }

        .logo-img { height: 40px; margin-right: 10px; }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; width: 100%; }
            .sidebar.show { transform: translateX(0); }
        }

        /* Mobile offcanvas */
        .offcanvas { 
            width: 300px !important; 
            background-color: var(--indigo) !important; 
            color: white; 
        }
        .offcanvas-body a { 
            color: white; 
            transition: 0.2s; 
        }
        .offcanvas-body a:hover { 
            background-color: var(--brand) !important; 
        }

#globalModalContainer {
    position: fixed;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: rgba(10, 25, 60, 0.55);
    backdrop-filter: blur(12px);
    z-index: 2000;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.25s ease, visibility 0.25s ease;
}

#globalModalContainer.active {
    opacity: 1;
    visibility: visible;
}

.modal-card {
    width: min(100%, 920px);
    max-height: min(100vh, 90vh);
    overflow-y: auto;
    border-radius: 24px;
    padding: 1.75rem;
    background: rgba(255, 255, 255, 0.92);
    box-shadow: 0 30px 80px rgba(8, 16, 48, 0.24);
    border: 1px solid rgba(255, 255, 255, 0.55);
    backdrop-filter: blur(18px);
    position: relative;
}

.modal-close {
    position: absolute;
    top: 18px;
    right: 18px;
    border: none;
    background: transparent;
    color: #1f2937;
    font-size: 1.75rem;
    cursor: pointer;
}

.modal-panel {
    display: none;
}

.modal-panel.active {
    display: block;
}

.modal-title {
    margin-bottom: 1rem;
    font-size: 1.5rem;
    color: #0f172a;
}

@media (max-width: 768px) {
    .modal-card {
        padding: 1.25rem;
        border-radius: 20px;
        width: 100%;
    }
}
    </style>
</head>
<body>

<nav class="header shadow-sm">
    <div class="d-flex align-items-center">
        <button class="btn d-lg-none me-2 text-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
            <i class="fas fa-bars fa-lg"></i>
        </button>
        <img src="img/Logo.png" alt="Logo" style="height: 40px;" class="me-2">
        <span class="fw-bold fs-4 d-none d-sm-inline">Apex Home Finder</span>
    </div>
    
    <div class="d-flex align-items-center ms-auto">
        <span class="me-3 d-none d-md-block">Admin: <strong><?= htmlspecialchars($admin['name'] ?? 'Admin'); ?></strong></span>
        <a href="Dashboard.php?page=notifications" class="btn btn-outline-light btn-sm"><i class="fas fa-bell"></i></a>
        <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</nav>

<!-- MOBILE SIDEBAR (OFFCANVAS) -->
<div class="offcanvas offcanvas-start" id="mobileMenu" tabindex="-1">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title text-white">Navigation</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div class="list-group list-group-flush">
            <a href="?page=dashboard_home" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-tachometer-alt me-3"></i> Dashboard
            </a>
            <a href="?page=add-admin" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-user-shield me-3"></i> Admins
            </a>
            <a href="?page=agent" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-users me-3"></i> Agents
            </a>
            <a href="?page=listproperty" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-building me-3"></i> Property listed
            </a>
            <a href="?page=listedproperty" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-building me-3"></i> Properties
            </a>
           
            <a href="?page=requested_properties" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-house-chimney me-3"></i> Requested Property
            </a>
            <a href="?page=analysis" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-chart-bar me-3"></i> Analysis
            </a>

            <a href="?page=map_section" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-map-marked-alt me-3"></i> Live Map
            </a>
            <a href="?page=demand-request" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-envelope-open-text me-3"></i> Demands
            </a>
            <a href="?page=receive_agent" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-user-check me-3"></i> Agent Approvals
            </a>
            <a href="?page=update-booking" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-hotel me-3"></i> Manage Hotels
            </a>
            <a href="?page=listing-hotel" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-calendar-check me-3"></i> View Bookings
            </a>
            <a href="?page=settings" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                <i class="fas fa-sliders-h me-3"></i> Settings
            </a>
             <a href="?page=notifications" class="list-group-item list-group-item-action text-white border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px;">
                   <i class="fas fa-bell"></i> notifications
            </a>
            <a href="logout.php" class="list-group-item list-group-item-action border-0" style="background-color: var(--indigo); font-size: 18px; padding: 18px 25px; color: var(--rainbow-orange) !important;">
                <i class="fas fa-sign-out-alt me-3"></i> Logout
            </a>
        </div>
    </div>
</div>

<!-- GLOBAL MODAL CONTAINER -->
<div id="globalModalContainer" class="modal-backdrop hidden" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <button id="closeModalBtn" class="modal-close" type="button" aria-label="Close modal">&times;</button>

        <section id="hotelFormSection" class="modal-panel hidden">
            <h2 id="modalTitle" class="modal-title">Add New Hotel</h2>
            <?php include 'hotel_form.php'; ?>
        </section>

        <section id="propertyFormSection" class="modal-panel hidden">
            <h2 class="modal-title">List New Property</h2>
            <?php include 'property_form.php'; ?>
        </section>
    </div>
</div>

<!-- DESKTOP SIDEBAR -->
<aside class="sidebar d-none d-lg-block">
    <div class="px-4 py-3">
        <span class="badge" style="background-color: var(--rainbow-orange); color: white; width: 100%; padding: 8px; border-radius: 4px; display: block; text-align: center;"><?= htmlspecialchars($admin['region'] ?? 'Global'); ?></span>
    </div>
    <a href="?page=dashboard_home" class="<?= $page=='dashboard_home'?'active':''; ?>"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="?page=add-admin" class="<?= $page=='add-admin'?'active':''; ?>"><i class="fas fa-user-shield me-2"></i> Admins</a>
    <a href="?page=agent" class="<?= $page=='agent'?'active':''; ?>"><i class="fas fa-users me-2"></i> Agents</a>
    <a href="?page=listproperty" class="<?= $page=='listproperty'?'active':''; ?>"><i class="fas fa-building me-2"></i> Property listed</a>
    <a href="?page=listedproperty" class="<?= $page=='listedproperty'?'active':''; ?>"><i class="fas fa-building me-2"></i> Properties</a>
    <a href="?page=requested_properties" class="<?= $page=='requested_properties'?'active':''; ?>"><i class="fas fa-house-chimney me-2"></i> Requested Property</a>
    <a href="?page=analysis" class="<?= $page=='analysis'?'active':''; ?>"><i class="fas fa-chart-bar me-2"></i> Analysis</a>
    <a href="?page=map_section" class="<?= $page=='map_section'?'active':''; ?>"><i class="fas fa-map-marked-alt me-2"></i> Live Map</a>
    <a href="?page=demand-request" class="<?= $page=='demand-request'?'active':''; ?>"><i class="fas fa-envelope-open-text me-2"></i> Demands</a>
    <a href="?page=receive_agent" class="<?= $page=='receive_agent'?'active':''; ?>"><i class="fas fa-user-check me-2"></i> Agent Approvals</a>
    <a href="?page=update-booking" class="<?= $page=='update-booking'?'active':''; ?>"><i class="fas fa-hotel me-2"></i> Manage Hotels</a>
    <a href="?page=listing-hotel" class="<?= $page=='listing-hotel'?'active':''; ?>"><i class="fas fa-calendar-check me-2"></i> View Bookings</a>
    <a href="?page=settings" class="<?= $page=='settings'?'active':''; ?>"><i class="fas fa-sliders-h me-2"></i> Settings</a>
    <a href="?page=notifications" class="<?= $page=='notifications'?'active':''; ?>"><i class="fas fa-bell me-2"></i> Notifications</a>
    <a href="logout.php" style="color: var(--rainbow-orange) !important;"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
</aside>

<main class="main-content">
    <div class="container-fluid p-0">
        <div class="d-flex gap-2 mb-4 p-3">
            <button id="addHotelBtn" class="btn btn-primary">Add New Hotel</button>
            <button id="listPropertyBtn" class="btn btn-outline-primary">List New Property</button>
        </div>
        <?php
        $file = $page . '.php';
        if (file_exists($file)) {
            include($file);
        } else {
            echo "<div class='alert alert-danger m-3'>Module '$page' not found.</div>";
        }
        ?>
    </div>
</main>

<!-- ESSENTIAL SCRIPTS FOR TOGGLE TO WORK -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleForm() {
    var x = document.getElementById("adminForm");
    x.style.display = (x.style.display === "none") ? "block" : "none";
}

function openEditModal(admin) {
    document.getElementById('edit_id').value = admin.id;
    document.getElementById('edit_name').value = admin.name;
    document.getElementById('edit_username').value = admin.username;
    document.getElementById('edit_region').value = admin.region;
    document.getElementById('edit_office_location').value = admin.office_location || '';
    
    var myModal = new bootstrap.Modal(document.getElementById('editModal'));
    myModal.show();
}

// Functions for listproperty.php
function togglePropertyForm() {
    const f = document.getElementById('propertyForm');
    f.style.display = (f.style.display === 'none') ? 'block' : 'none';
}

function openEdit(id) {
    fetch('get_property_data.php?id=' + id)
        .then(response => response.text())
        .then(html => {
            document.getElementById('editSection').innerHTML = html;
            document.getElementById('editSection').style.display = 'block';
            // Scroll to the edit form
            document.getElementById('editSection').scrollIntoView({ behavior: 'smooth' });
        })
        .catch(error => console.error('Error loading edit form:', error));
}

function closeEditSection() {
    document.getElementById('editSection').style.display = 'none';
}
</script>
<script>
(function() {
    const modal = document.getElementById('globalModalContainer');
    const hotelPanel = document.getElementById('hotelFormSection');
    const propertyPanel = document.getElementById('propertyFormSection');
    const addHotelBtn = document.getElementById('addHotelBtn');
    const listPropertyBtn = document.getElementById('listPropertyBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');

    function openModal(panel) {
        if (!modal || !hotelPanel || !propertyPanel) return;

        hotelPanel.classList.remove('active');
        propertyPanel.classList.remove('active');
        hotelPanel.classList.add('hidden');
        propertyPanel.classList.add('hidden');

        panel.classList.remove('hidden');
        panel.classList.add('active');

        modal.classList.add('active');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
        hotelPanel.classList.remove('active');
        propertyPanel.classList.remove('active');
        hotelPanel.classList.add('hidden');
        propertyPanel.classList.add('hidden');
    }

    if (addHotelBtn) {
        addHotelBtn.addEventListener('click', function() {
            openModal(hotelPanel);
        });
    }

    if (listPropertyBtn) {
        listPropertyBtn.addEventListener('click', function() {
            if (modal && propertyPanel) {
                openModal(propertyPanel);
            } else {
                window.location.href = 'Dashboard.php?page=listproperty';
            }
        });
    }

    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', closeModal);
    }

    if (modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeModal();
            }
        });
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });
})();
</script>
<?php ob_end_flush(); // End output buffering ?>
</body>
</html>
