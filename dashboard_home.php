<?php
// 1. Link to your central database connection
require_once 'confi.php'; 

// Ensure session is active for personalization if needed
if (session_status() === PHP_SESSION_NONE) { session_start(); }

try {
    // 2. Fetch Basic Stats using PDO (consistent with confi.php)
    $total_properties = $pdo->query("SELECT COUNT(*) FROM property")->fetchColumn() ?: 0;
    $total_admins = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() ?: 0;

    // Fixed: Using 'status' column to match your setup.sql
    $unread_notifications = $pdo->query("SELECT COUNT(*) FROM notifications WHERE status = 'unread'")->fetchColumn() ?: 0;

    // Fetch Recent Properties for the UI
    $recent_stmt = $pdo->query("SELECT * FROM property ORDER BY id DESC LIMIT 3");
    $recent_properties = $recent_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("<div class='alert alert-danger'>Database Error: " . $e->getMessage() . "</div>");
}
?>

<div class="container-fluid mt-4">
    <div class="mb-4 d-flex justify-content-between align-items-end">
        <div>
            <h2 class="fw-bold text-dark mb-0"><i class="fas fa-th-large text-primary me-2"></i>Dashboard Overview</h2>
            <p class="text-muted mb-0">Real-time status of Apex Home Finder listings and staff.</p>
        </div>
        <div class="text-muted small">
            <i class="fas fa-calendar-alt me-1"></i> <?= date('F d, Y') ?>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="row g-4">
        <!-- Properties Stat -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-blue-50 p-3 rounded-circle me-3">
                        <i class="fas fa-home fa-2xl text-blue-600"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase text-muted small fw-bold mb-1">Total Properties</h6>
                        <h2 class="fw-black mb-0"><?= number_format($total_properties) ?></h2>
                        <a href="?page=listproperty" class="btn btn-sm btn-primary mt-2">Manage Listings</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Admins/Staff Stat -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-emerald-50 p-3 rounded-circle me-3">
                        <i class="fas fa-users-cog fa-2xl text-emerald-600"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase text-muted small fw-bold mb-1">Total Staff</h6>
                        <h2 class="fw-black mb-0"><?= number_format($total_admins) ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <!-- Notifications Stat -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-red-50 p-3 rounded-circle me-3">
                        <i class="fas fa-bell fa-2xl text-red-600"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase text-muted small fw-bold mb-1">Unread Alerts</h6>
                        <h2 class="fw-black mb-0"><?= number_format($unread_notifications) ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RECENT PROPERTIES SECTION -->
    <div class="mt-5 pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Recently Listed Properties</h4>
            <a href="?page=listproperty" class="btn btn-sm btn-outline-dark rounded-pill px-4 fw-bold">View Inventory</a>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($recent_properties)): ?>
                <?php foreach ($recent_properties as $property): ?>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 property-hover-card">
                            <?php
                            // FIXED: Using img1 from your 7-image upload system
                            $image_src = !empty($property['img1']) ? 'uploads/' . $property['img1'] : 'assets/img/placeholder.jpg';
                            ?>
                            <div class="position-relative">
                                <img src="<?= htmlspecialchars($image_src) ?>" 
                                     class="card-img-top" 
                                     alt="Property" 
                                     style="height: 220px; object-fit: cover;">
                                <span class="position-absolute top-0 end-0 m-3 badge rounded-pill bg-white text-dark shadow-sm">
                                    <?= ucfirst($property['status'] ?? 'Available') ?>
                                </span>
                            </div>
                            
                            <div class="card-body p-4">
                                <p class="text-primary small fw-bold mb-1"><?= htmlspecialchars($property['category'] ?? 'Property') ?></p>
                                <h5 class="card-title fw-bold text-dark mb-2"><?= htmlspecialchars($property['title']) ?></h5>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i> 
                                    <?= htmlspecialchars($property['location']) ?>, <?= htmlspecialchars($property['town'] ?? '') ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <div class="fw-black text-dark fs-4">
                                        <?= number_format($property['price_fr']) ?> <small class="fs-6">XAF</small>
                                    </div>
                                    <a href="property-details.php?id=<?= $property['id'] ?>" class="btn btn-primary btn-sm px-3 rounded-pill">View</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="bg-light rounded-4 p-5">
                        <i class="fas fa-layer-group fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No properties listed yet.</h5>
                        <a href="?page=listproperty" class="btn btn-primary mt-3">Add Your First Property</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Professional dashboard colors and typography */
    .bg-blue-50 { background-color: #eff6ff; }
    .bg-emerald-50 { background-color: #ecfdf5; }
    .bg-red-50 { background-color: #fef2f2; }
    .fw-black { font-weight: 800; }
    .property-hover-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .property-hover-card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1) !important; }
</style>
