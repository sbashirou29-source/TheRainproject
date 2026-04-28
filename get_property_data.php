<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once 'confi.php';

// Database Connection
$conn = new mysqli('localhost', 'root', '', 'hfinder');
if ($conn->connect_error) { 
    die('Connection failed: ' . $conn->connect_error); 
}

// Check ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid ID');
}

$id = (int)$_GET['id'];

// Fetch property
$stmt = $conn->prepare("SELECT * FROM property WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$property = $result->fetch_assoc();
$stmt->close();

if (!$property) {
    die('Property not found');
}

// Determine referrer page
$referrer = isset($_GET['from']) ? $_GET['from'] : 'listproperty.php';

// Output the form HTML
?>
<div class="card mt-4 shadow border-0 rounded-3">
    <div class="card-header bg-warning text-white py-3">
        <h5 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i> Edit Property</h5>
    </div>
    <div class="card-body p-4">
        <form action="update_property.php" method="POST" class="row g-3">
            <input type="hidden" name="id" value="<?= $property['id'] ?>">
            <input type="hidden" name="from" value="<?= htmlspecialchars($referrer) ?>">
            <div class="col-md-6">
                <label class="form-label fw-bold">Title</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($property['title']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Price (XAF)</label>
                <input type="number" name="price_fr" class="form-control" value="<?= $property['price_fr'] ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">Location</label>
                <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($property['location']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select" required>
                    <option value="available" <?= $property['status'] == 'available' ? 'selected' : '' ?>>Available</option>
                    <option value="sold" <?= $property['status'] == 'sold' ? 'selected' : '' ?>>Sold</option>
                    <option value="rented" <?= $property['status'] == 'rented' ? 'selected' : '' ?>>Rented</option>
                </select>
            </div>
            <div class="col-12 text-end mt-4">
                <button type="button" class="btn btn-light me-2" onclick="closeEditSection();">Cancel</button>
                <button type="submit" class="btn btn-success px-5 fw-bold shadow-sm">Update Property</button>
            </div>
        </form>
    </div>
</div>