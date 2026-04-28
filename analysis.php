<?php
require_once 'confi.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// --- 1. DATA FETCHING LOGIC ---
try {
    // General KPI Stats
    $total_agents = $pdo->query("SELECT COUNT(*) FROM admins WHERE role='admin'")->fetchColumn() ?: 0;
    
    // Properties: Available (status = 'available') vs Sold (status = 'sold')
    $available_properties = $pdo->query("SELECT COUNT(*) FROM properties WHERE status = 'available'")->fetchColumn() ?: 0;
    $sold_properties = $pdo->query("SELECT COUNT(*) FROM properties WHERE status = 'sold'")->fetchColumn() ?: 0;
    $total_inventory = $available_properties + $sold_properties;

    // Daily Visitors (Last 24 Hours)
    $total_visitors = $pdo->query("SELECT COUNT(*) FROM analytics WHERE visited_at > NOW() - INTERVAL 1 DAY")->fetchColumn() ?: 0;

    // Success Rate Calculation
    $success_rate = ($total_inventory > 0) ? round(($sold_properties / $total_inventory) * 100, 1) : 0;

    // 2. Regional Analysis Data (For Charts & Table Breakdown)
    $regions = $pdo->query("SELECT region as region_name, COUNT(*) as count FROM properties GROUP BY region ORDER BY count DESC")->fetchAll(PDO::FETCH_ASSOC);
    $reg_names = array_column($regions, 'region_name') ?: ['General'];
    $reg_counts = array_column($regions, 'count') ?: [0];

    // 3. Visitor Intent / Market Category Split
    $categories = $pdo->query("SELECT category, COUNT(*) as count FROM properties GROUP BY category")->fetchAll(PDO::FETCH_ASSOC);
    $cat_labels = array_column($categories, 'category') ?: ['House', 'Land'];
    $cat_counts = array_column($categories, 'count') ?: [0, 0];

} catch (PDOException $e) {
    die("<div class='alert alert-danger'>Database Error: " . $e->getMessage() . "</div>");
}
?>

<!-- --- 2. CSS STYLING --- -->
<style>
    :root { --apex-red: #DD183B; --apex-dark: #1A1A1B; --apex-light: #f8fafc; }
    
    /* KPI Cards */
    .stat-card {
        background: #fff;
        border-radius: 16px;
        padding: 1.5rem;
        border-left: 5px solid var(--apex-red);
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.03);
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.08);
    }

    /* Chart & Table Boxes */
    .analysis-box {
        background: #fff;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        height: 100%;
        border: 1px solid #f1f5f9;
    }

    .table-custom thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
        padding: 15px;
    }
    
    .progress-bar-custom {
        height: 8px;
        border-radius: 10px;
        background-color: var(--apex-red);
    }
</style>

<!-- --- 3. UI LAYOUT --- -->
<div class="container-fluid py-4">
    
    <!-- KPI SECTION -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card">
                <p class="text-muted small fw-bold mb-1 uppercase tracking-wider">Daily Visitors</p>
                <h3 class="fw-black mb-0"><?= number_format($total_visitors) ?></h3>
                <small class="text-primary font-bold"><i class="fas fa-eye me-1"></i> Live Views</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="border-left-color: #10b981;">
                <p class="text-muted small fw-bold mb-1 uppercase tracking-wider">Success Rate</p>
                <h3 class="fw-black mb-0"><?= $success_rate ?>%</h3>
                <small class="text-success font-bold"><i class="fas fa-check-circle me-1"></i> Closures</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="border-left-color: #3b82f6;">
                <p class="text-muted small fw-bold mb-1 uppercase tracking-wider">Active Agents</p>
                <h3 class="fw-black mb-0"><?= $total_agents ?></h3>
                <small class="text-blue-500 font-bold"><i class="fas fa-user-shield me-1"></i> Staff</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <p class="text-muted small fw-bold mb-1 uppercase tracking-wider">Total Inventory</p>
                <h3 class="fw-black mb-0"><?= $total_inventory ?></h3>
                <small class="text-danger font-bold"><i class="fas fa-boxes me-1"></i> Total Listings</small>
            </div>
        </div>
    </div>

    <!-- CHARTS SECTION -->
    <div class="row g-4 mb-5">
        <!-- Regional Bar Chart -->
        <div class="col-lg-7">
            <div class="analysis-box">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Regional Distribution</h5>
                    <span class="badge bg-light text-dark border">Live Data</span>
                </div>
                <canvas id="regionalChart" style="max-height: 320px;"></canvas>
            </div>
        </div>

        <!-- Category Doughnut Chart -->
        <div class="col-lg-5">
            <div class="analysis-box">
                <h5 class="fw-bold mb-4">Market Category Split</h5>
                <canvas id="categoryChart" style="max-height: 320px;"></canvas>
            </div>
        </div>
    </div>

    <!-- DATA TABLE SECTION -->
    <div class="row">
        <div class="col-12">
            <div class="analysis-box p-0 overflow-hidden">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><i class="fas fa-table text-danger me-2"></i>Detailed Regional Performance</h5>
                    <button class="btn btn-sm btn-dark" onclick="window.print()">Export PDF</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-custom">
                        <thead>
                            <tr>
                                <th class="ps-4">Region Name</th>
                                <th>Active Listings</th>
                                <th>Market Share (%)</th>
                                <th class="text-center">Demand Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($regions as $row): 
                                $share = ($total_inventory > 0) ? round(($row['count'] / $total_inventory) * 100, 1) : 0;
                            ?>
                            <tr>
                                <td class="ps-4 fw-bold text-dark"><?= htmlspecialchars($row['region_name']) ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="fw-bold me-3"><?= $row['count'] ?></span>
                                        <div class="progress flex-grow-1" style="max-width: 120px; height: 6px;">
                                            <div class="progress-bar progress-bar-custom" style="width: <?= $share ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="text-muted fw-bold"><?= $share ?>%</span></td>
                                <td class="text-center">
                                    <?php if($share > 30): ?>
                                        <span class="badge bg-success-soft text-success px-3 py-2"><i class="fas fa-arrow-up me-1"></i> High</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark px-3 py-2">Stable</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- --- 4. JAVASCRIPT & CHARTS --- -->
<script src="https://jsdelivr.net"></script>
<script>
    // Regional Bar Chart Implementation
    new Chart(document.getElementById('regionalChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($reg_names) ?>,
            datasets: [{
                label: 'Listings',
                data: <?= json_encode($reg_counts) ?>,
                backgroundColor: '#DD183B',
                borderRadius: 10,
                barThickness: 35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });

    // Category Doughnut Chart Implementation
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($cat_labels) ?>,
            datasets: [{
                data: <?= json_encode($cat_counts) ?>,
                backgroundColor: ['#DD183B', '#1A1A1B', '#3b82f6', '#10b981'],
                borderWidth: 0,
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { position: 'bottom', labels: { padding: 25, usePointStyle: true, font: { size: 12, weight: '600' } } }
            }
        }
    });
</script>
