<?php
// 1. Database Connection (Ensuring it uses your confi.php)
require_once 'confi.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$status_msg = "";

// 1.5 HANDLE FORM SUBMISSION (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['name'])) {
    try {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $property_type = trim($_POST['property_type'] ?? '');
        $budget = trim($_POST['budget'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $message = trim($_POST['message'] ?? '');
        
        // Insert into database
        $stmt = $pdo->prepare("
            INSERT INTO demand_requests (name, phone, property_type, budget, location, message, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())
        ");
        
        if ($stmt->execute([$name, $phone, $property_type, $budget, $location, $message])) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Request submitted successfully']);
            exit;
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Database error']);
            exit;
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        exit;
    }
}

// 2. HANDLE ADMIN ACTIONS (Attend/Delete)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        if ($_GET['action'] == 'attend') {
            $stmt = $pdo->prepare("UPDATE demand_requests SET status = 'contacted' WHERE id = ?");
            if ($stmt->execute([$id])) {
                $_SESSION['status_msg'] = "✅ Request marked as contacted!";
            }
        } elseif ($_GET['action'] == 'delete') {
            $stmt = $pdo->prepare("DELETE FROM demand_requests WHERE id = ?");
            if ($stmt->execute([$id])) {
                $_SESSION['status_msg'] = "🗑️ Request deleted successfully.";
            }
        }
    } catch (PDOException $e) {
        $_SESSION['status_msg'] = "❌ Error: " . $e->getMessage();
    }
    // Fixed Redirect to stay in index.php dashboard
    echo "<script>window.location.href='Dashboard.php?page=demand-request';</script>";
    exit();
}

// Fetch session message
if (isset($_SESSION['status_msg'])) {
    $status_msg = $_SESSION['status_msg'];
    unset($_SESSION['status_msg']);
}

// 3. FETCH DATA
$pending = $pdo->query("SELECT * FROM demand_requests WHERE status = 'pending' ORDER BY created_at DESC")->fetchAll();
$contacted = $pdo->query("SELECT * FROM demand_requests WHERE status = 'contacted' ORDER BY created_at DESC")->fetchAll();
?>

<style>
    /* Full Width & Feeding Logic */
    .demand-wrapper { width: 100%; margin: 0; padding: 0; }
    
    /* Table Styling for Laptop (100% Width) */
    .res-table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
    .res-table th { padding: 15px; color: #64748b; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
    .res-table tr { background: #ffffff; box-shadow: 0 4px 6px rgba(0,0,0,0.02); transition: 0.3s; }
    .res-table tr:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.05); }
    .res-table td { padding: 18px 15px; vertical-align: middle; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; }
    .res-table td:first-child { border-left: 1px solid #f1f5f9; border-radius: 12px 0 0 12px; }
    .res-table td:last-child { border-right: 1px solid #f1f5f9; border-radius: 0 12px 12px 0; }

    /* Action Buttons - High Visibility */
    .act-btn { 
        width: 40px; height: 40px; display: inline-flex; align-items: center; 
        justify-content: center; border-radius: 10px; text-decoration: none; 
        font-size: 18px; transition: 0.2s; border: none;
    }
    .btn-mark { background-color: #d1fae5; color: #059669 !important; border: 1px solid #10b981; }
    .btn-mark:hover { background-color: #10b981; color: white !important; }
    
    .btn-del { background-color: #fee2e2; color: #dc2626 !important; border: 1px solid #ef4444; }
    .btn-del:hover { background-color: #ef4444; color: white !important; }

    /* Mobile Responsive "Card" View */
    @media (max-width: 992px) {
        .res-table thead { display: none; }
        .res-table tr { display: block; margin-bottom: 20px; border-radius: 15px; padding: 10px; border: 1px solid #e2e8f0; }
        .res-table td { 
            display: flex; justify-content: space-between; align-items: center; 
            border: none; padding: 10px 5px; width: 100%; border-bottom: 1px solid #f1f5f9; 
        }
        .res-table td:last-child { border-bottom: none; justify-content: center; gap: 15px; padding-top: 15px; }
        .res-table td::before { content: attr(data-label); font-weight: 700; color: #64748b; font-size: 12px; }
    }
</style>

<div class="demand-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark m-0"><i class="fas fa-file-invoice text-danger me-2"></i> Client Demands</h2>
        <?php if($status_msg): ?>
            <div class="alert alert-success py-2 px-4 m-0 animate__animated animate__fadeInDown"><?= $status_msg ?></div>
        <?php endif; ?>
    </div>

    <!-- SECTION: PENDING -->
    <div class="mb-5">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-hourglass-half me-2"></i> New Requests</h5>
        <?php if(empty($pending)): ?>
            <div class="alert alert-light border-dashed text-center py-5 text-muted">No pending property requests found.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="res-table">
                    <thead>
                        <tr>
                            <th>Client Name</th>
                            <th>Phone Number</th>
                            <th>Property Type</th>
                            <th>Budget</th>
                            <th>Location</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending as $row): ?>
                        <tr>
                            <td data-label="Name" class="fw-bold text-dark"><?= htmlspecialchars($row['name']) ?></td>
                            <td data-label="Phone" class="text-primary fw-bold"><?= htmlspecialchars($row['phone']) ?></td>
                            <td data-label="Property"><?= htmlspecialchars($row['property_type']) ?></td>
                            <td data-label="Budget" class="text-success fw-bold"><?= number_format($row['budget']) ?> Frs</td>
                            <td data-label="Location"><?= htmlspecialchars($row['location']) ?></td>
                            <td class="text-center">
                                <!-- THE MARK BUTTON -->
                                <a href="Dashboard.php?page=demand-request&action=attend&id=<?= $row['id'] ?>" class="act-btn btn-mark" title="Mark as Contacted">
                                    <i class="fas fa-check-circle"></i>
                                </a>
                                <a href="Dashboard.php?page=demand-request&action=delete&id=<?= $row['id'] ?>" class="act-btn btn-del ms-2" onclick="return confirm('Delete this request?')" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- SECTION: CONTACTED -->
    <div class="opacity-75">
        <h5 class="text-muted fw-bold mb-3"><i class="fas fa-check-double me-2"></i> Contacted / Processed</h5>
        <?php if(empty($contacted)): ?>
            <p class="small text-muted ps-2">No history yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="res-table">
                    <tbody>
                        <?php foreach ($contacted as $row): ?>
                        <tr>
                            <td data-label="Name"><?= htmlspecialchars($row['name']) ?></td>
                            <td data-label="Phone"><?= htmlspecialchars($row['phone']) ?></td>
                            <td data-label="Property"><?= htmlspecialchars($row['property_type']) ?></td>
                            <td data-label="Budget"><?= number_format($row['budget']) ?> Frs</td>
                            <td data-label="Location"><?= htmlspecialchars($row['location']) ?></td>
                            <td class="text-center">
                                <a href="Dashboard.php?page=demand-request&action=delete&id=<?= $row['id'] ?>" class="act-btn btn-del" onclick="return confirm('Delete permanently?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Auto-hide alert after 3 seconds
    setTimeout(() => {
        let alert = document.querySelector('.alert-success');
        if(alert) alert.style.display = 'none';
    }, 3000);
</script>
