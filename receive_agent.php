<?php
// receive_agent.php - Admin Approval Panel for Agent Requests

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hfinder');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$success_message = '';
$error_message = '';

// Handle Accept action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $request_id = intval($_POST['request_id'] ?? 0);

    if ($action === 'accept' && $request_id > 0) {
        // Start transaction
        $conn->begin_transaction();

        try {
            // Get request data
            $select_stmt = $conn->prepare("SELECT * FROM agent_requests WHERE id = ?");
            $select_stmt->bind_param('i', $request_id);
            $select_stmt->execute();
            $result = $select_stmt->get_result();
            $request = $result->fetch_assoc();

            if (!$request) {
                throw new Exception('Request not found.');
            }

            // Insert into agents table
            $insert_stmt = $conn->prepare("INSERT INTO agents (name, image, region, town, phone, whatsapp, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insert_stmt->bind_param('sssssss', $request['name'], $request['image'], $request['region'], $request['town'], $request['phone'], $request['whatsapp'], $request['message']);
            
            if (!$insert_stmt->execute()) {
                throw new Exception('Failed to add agent.');
            }

            // Delete from agent_requests
            $delete_stmt = $conn->prepare("DELETE FROM agent_requests WHERE id = ?");
            $delete_stmt->bind_param('i', $request_id);
            
            if (!$delete_stmt->execute()) {
                throw new Exception('Failed to remove request.');
            }

            $conn->commit();
            $success_message = '✓ Agent accepted successfully!';
            $select_stmt->close();
            $insert_stmt->close();
            $delete_stmt->close();

        } catch (Exception $e) {
            $conn->rollback();
            $error_message = '✗ Error: ' . $e->getMessage();
        }
    }

    // Handle Decline action
    if ($action === 'decline' && $request_id > 0) {
        try {
            // Get request data to find image
            $select_stmt = $conn->prepare("SELECT image FROM agent_requests WHERE id = ?");
            $select_stmt->bind_param('i', $request_id);
            $select_stmt->execute();
            $result = $select_stmt->get_result();
            $request = $result->fetch_assoc();

            if ($request && $request['image']) {
                $image_path = 'uploads/agents/' . $request['image'];
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }

            // Delete request
            $delete_stmt = $conn->prepare("DELETE FROM agent_requests WHERE id = ?");
            $delete_stmt->bind_param('i', $request_id);
            
            if ($delete_stmt->execute()) {
                $success_message = '✓ Request declined and deleted.';
            } else {
                throw new Exception('Failed to delete request.');
            }

            $select_stmt->close();
            $delete_stmt->close();

        } catch (Exception $e) {
            $error_message = '✗ Error: ' . $e->getMessage();
        }
    }
}

// Fetch pending requests
$requests_result = $conn->query("SELECT * FROM agent_requests ORDER BY created_at DESC");
$requests = [];
if ($requests_result) {
    while ($row = $requests_result->fetch_assoc()) {
        $requests[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Requests - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg);
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: var(--indigo);
            font-size: 2rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header h1 i {
            color: var(--sky);
        }

        .header p {
            color: var(--muted);
            font-size: 1rem;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background: rgba(33, 141, 48, 0.1);
            border-left: 4px solid var(--accent);
            color: var(--accent);
        }

        .alert-error {
            background: rgba(255, 77, 77, 0.1);
            border-left: 4px solid #e74c3c;
            color: #e74c3c;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-top: 4px solid var(--brand);
        }

        .stat-card h3 {
            color: var(--muted);
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .stat-card p {
            font-size: 2rem;
            font-weight: 700;
            color: var(--indigo);
        }

        .table-wrapper {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .table-header {
            padding: 20px;
            background: linear-gradient(135deg, var(--sky), var(--brand));
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h2 {
            margin: 0;
            font-size: 1.3rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f5f5f5;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--indigo);
            border-bottom: 2px solid #e0e0e0;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        .agent-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .agent-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--card), var(--sky));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }

        .agent-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .agent-details h4 {
            margin: 0;
            color: var(--indigo);
            font-size: 0.95rem;
        }

        .agent-details p {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 0.85rem;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-pending {
            background: rgba(255, 165, 0, 0.2);
            color: var(--rainbow-orange);
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        button {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-accept {
            background: var(--accent);
            color: white;
        }

        .btn-accept:hover {
            background: darken(var(--accent), 10%);
            transform: translateY(-2px);
        }

        .btn-decline {
            background: #e74c3c;
            color: white;
        }

        .btn-decline:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        .btn-view {
            background: var(--sky);
            color: white;
        }

        .btn-view:hover {
            background: darken(var(--sky), 10%);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--card);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: var(--indigo);
            margin-bottom: 10px;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.4);
            animation: fadeIn 0.3s ease;
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 90%;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            margin: 0;
            color: var(--indigo);
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--muted);
        }

        .close-btn:hover {
            color: var(--indigo);
        }

        .modal-body {
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: var(--muted);
        }

        .info-value {
            color: var(--indigo);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .header h1 {
                font-size: 1.5rem;
            }

            table {
                font-size: 0.9rem;
            }

            th, td {
                padding: 10px;
            }

            .action-buttons {
                flex-direction: column;
            }

            button {
                width: 100%;
            }

            .agent-info {
                flex-direction: column;
                align-items: flex-start;
            }

            .modal-content {
                width: 95%;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <div class="header">
        <h1><i class="fas fa-user-tie"></i> Agent Requests Approval</h1>
        <p>Review and approve pending agent registration requests</p>
    </div>

    <!-- Alerts -->
    <?php if ($success_message): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span><?php echo htmlspecialchars($success_message); ?></span>
        </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <span><?php echo htmlspecialchars($error_message); ?></span>
        </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <h3>Total Requests</h3>
            <p><?php echo count($requests); ?></p>
        </div>
        <div class="stat-card">
            <h3>Pending Review</h3>
            <p><?php echo count($requests); ?></p>
        </div>
        <div class="stat-card">
            <h3>Status</h3>
            <p><?php echo count($requests) > 0 ? 'Active' : 'No Requests'; ?></p>
        </div>
    </div>

    <!-- Table -->
    <div class="table-wrapper">
        <div class="table-header">
            <h2>Pending Requests</h2>
            <span><?php echo count($requests); ?> requests</span>
        </div>

        <?php if (count($requests) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Agent Info</th>
                        <th>Location</th>
                        <th>Contact</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td>
                                <div class="agent-info">
                                    <div class="agent-avatar">
                                        <?php if ($req['image'] && file_exists('uploads/agents/' . $req['image'])): ?>
                                            <img src="uploads/agents/<?php echo htmlspecialchars($req['image']); ?>" alt="Avatar">
                                        <?php else: ?>
                                            <?php echo strtoupper(substr($req['name'], 0, 1)); ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="agent-details">
                                        <h4><?php echo htmlspecialchars($req['name']); ?></h4>
                                        <p><span class="status-badge status-pending">Pending</span></p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($req['region']); ?></strong><br>
                                <small><?php echo htmlspecialchars($req['town']); ?></small>
                            </td>
                            <td>
                                <small>
                                    <strong>Ph:</strong> <?php echo htmlspecialchars($req['phone']); ?><br>
                                    <strong>WA:</strong> <?php echo htmlspecialchars($req['whatsapp']); ?>
                                </small>
                            </td>
                            <td>
                                <small><?php echo date('M d, Y', strtotime($req['created_at'])); ?></small>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-view" onclick="viewDetails(<?php echo $req['id']; ?>, '<?php echo htmlspecialchars($req['name']); ?>', '<?php echo htmlspecialchars($req['region']); ?>', '<?php echo htmlspecialchars($req['town']); ?>', '<?php echo htmlspecialchars($req['phone']); ?>', '<?php echo htmlspecialchars($req['whatsapp']); ?>', '<?php echo htmlspecialchars($req['message']); ?>')">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="accept">
                                        <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                        <button type="submit" class="btn-accept" onclick="return confirm('Accept this agent?')">
                                            <i class="fas fa-check"></i> Accept
                                        </button>
                                    </form>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="decline">
                                        <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                        <button type="submit" class="btn-decline" onclick="return confirm('Decline this request? This action cannot be undone.')">
                                            <i class="fas fa-times"></i> Decline
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No Pending Requests</h3>
                <p>All agent requests have been reviewed. Check back later for new applications.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal for viewing details -->
<div id="detailsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Agent Details</h2>
            <button class="close-btn" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="info-row">
                <span class="info-label">Full Name:</span>
                <span class="info-value" id="modal-name"></span>
            </div>
            <div class="info-row">
                <span class="info-label">Region:</span>
                <span class="info-value" id="modal-region"></span>
            </div>
            <div class="info-row">
                <span class="info-label">Town:</span>
                <span class="info-value" id="modal-town"></span>
            </div>
            <div class="info-row">
                <span class="info-label">Phone:</span>
                <span class="info-value" id="modal-phone"></span>
            </div>
            <div class="info-row">
                <span class="info-label">WhatsApp:</span>
                <span class="info-value" id="modal-whatsapp"></span>
            </div>
            <div class="info-row">
                <span class="info-label">Message:</span>
                <span class="info-value" id="modal-message"></span>
            </div>
        </div>
    </div>
</div>

<script>
    function viewDetails(id, name, region, town, phone, whatsapp, message) {
        document.getElementById('modal-name').textContent = name;
        document.getElementById('modal-region').textContent = region;
        document.getElementById('modal-town').textContent = town;
        document.getElementById('modal-phone').textContent = phone;
        document.getElementById('modal-whatsapp').textContent = whatsapp;
        document.getElementById('modal-message').textContent = message || 'No message';
        
        document.getElementById('detailsModal').classList.add('show');
    }

    function closeModal() {
        document.getElementById('detailsModal').classList.remove('show');
    }

    window.onclick = function(event) {
        const modal = document.getElementById('detailsModal');
        if (event.target === modal) {
            modal.classList.remove('show');
        }
    }
</script>

</body>
</html>

<?php
$conn->close();
?>
