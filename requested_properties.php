<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'hfinder');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

require_once 'confi.php';

// Handle POST submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['custName'])) {
    $property_id = isset($_POST['property_id']) ? (int)$_POST['property_id'] : NULL;
    $property_title = isset($_POST['property_title']) ? htmlspecialchars($_POST['property_title']) : 'General Inquiry';
    
   // Keep this line in your PHP to handle empty form submissions
$price = isset($_POST['price']) ? (float)$_POST['price'] : 0.00;
    
    $customer_name = htmlspecialchars($_POST['custName']);
    $customer_phone = htmlspecialchars($_POST['custPhone']);
    $move_in_date = !empty($_POST['moveInDate']) ? $_POST['moveInDate'] : NULL;

    // INSERT includes 'price' (isdsss)
    $stmt = $conn->prepare("INSERT INTO requested_properties (property_id, property_title, price, customer_name, customer_phone, move_in_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('isdsss', $property_id, $property_title, $price, $customer_name, $customer_phone, $move_in_date);

    if ($stmt->execute()) {
        header("Location: property-details.php?id=" . $property_id . "&success=1");
        exit;
    }
    $stmt->close();
}

// Get all requests for the Dashboard
$query = "SELECT * FROM requested_properties ORDER BY created_at DESC";
$result = $conn->query($query);
$requests = $result->fetch_all(MYSQLI_ASSOC);

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM requested_properties WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        header("Location: Dashboard.php?page=property_requests&deleted=1");
        exit;
    }
    $stmt->close();
}
?>


<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-envelope text-[#DD183B]"></i> Property Requests</h2>
        <div class="badge bg-primary fs-6"><?php echo count($requests); ?> Total Requests</div>
    </div>

    <?php if (empty($requests)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Property Requests Yet</h5>
            <p class="text-muted">Requests from the website will appear here.</p>
        </div>
    </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Customer Name</th>
                            <th>Contact Phone</th>
                            <th>Property Title</th>
                            <th>Budget/Type</th>
                            <th>Status</th>
                            <th>Request Date</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                        <tr>
                            <td class="ps-3"><?php echo $request['id']; ?></td>
                            <td class="fw-bold"><?php echo htmlspecialchars($request['customer_name'] ?? $request['name'] ?? 'N/A'); ?></td>
                            <td>
                                <a href="tel:<?php echo htmlspecialchars($request['customer_phone'] ?? $request['phone'] ?? ''); ?>" class="text-decoration-none">
                                    <i class="fas fa-phone-alt me-1 small"></i> <?php echo htmlspecialchars($request['customer_phone'] ?? $request['phone'] ?? 'N/A'); ?>
                                </a>
                            </td>
                            <td>
                                <div class="small fw-bold"><?php echo htmlspecialchars($request['property_title'] ?? 'General Inquiry'); ?></div>
                                <div class="text-muted extra-small"><?php echo htmlspecialchars($request['location'] ?? 'N/A'); ?></div>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark"><?php echo htmlspecialchars($request['property_type'] ?? 'Request'); ?></span>
                                <div class="small mt-1"><?php echo number_format($request['budget'] ?? 0); ?> Frs</div>
                            </td>
                            <td>
                                <span class="badge rounded-pill <?php echo ($request['status'] ?? 'pending') == 'pending' ? 'bg-warning text-dark' : 'bg-success'; ?>">
                                    <?php echo ucfirst($request['status'] ?? 'pending'); ?>
                                </span>
                            </td>
                            <td class="small text-muted"><?php echo date('M d, Y H:i', strtotime($request['created_at'])); ?></td>
                            <td class="text-end pe-3">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewRequest(<?php echo $request['id']; ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteRequest(<?php echo $request['id']; ?>, '<?php echo htmlspecialchars($request['customer_name'] ?? $request['name'] ?? 'Client'); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Request Details Modal -->
<div class="modal fade" id="requestModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Property Request Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="requestDetails">
                <!-- AJAX loaded content -->
            </div>
        </div>
    </div>
</div>

<script>
function viewRequest(id) {
    alert('Full request details for ID: ' + id);
}

function deleteRequest(id, name) {
    if (confirm('Delete request from ' + name + '? This cannot be undone.')) {
        window.location.href = 'Dashboard.php?page=requested_properties&delete=' + id;
    }
}
</script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Property Requests</title>
    <script src="https://tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cloudflare.com">
    <style>
        @import url('https://googleapis.com');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .extra-small { font-size: 0.75rem; }
    </style>
</head>
<body class="bg-slate-50 p-4 md:p-10">
    <div class="max-w-6xl mx-auto mt-10">
        <p class="text-center text-slate-400 text-xs font-bold uppercase tracking-widest">Powered by Bamenda Estates Admin</p>
    </div>
</body>
</html>
