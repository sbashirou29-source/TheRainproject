<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 1. Database Connection
$conn = new mysqli('localhost', 'root', '', 'hfinder');
if ($conn->connect_error) { 
    die('Connection failed: ' . $conn->connect_error); 
}

require_once 'confi.php';

$message = "";

// Check if id is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: listproperty.php');
    exit;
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
    header('Location: listproperty.php');
    exit;
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $price = (float)$_POST['price_fr'];
    $location = trim($_POST['location']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE property SET title=?, price_fr=?, location=?, status=? WHERE id=?");
    $stmt->bind_param('sdssi', $title, $price, $location, $status, $id);
    if ($stmt->execute()) {
        header('Location: listproperty.php?updated=1');
        exit;
    } else {
        $message = "❌ Error updating property: " . $stmt->error;
    }
    $stmt->close();
}
?>

<div class="container-fluid mt-4 pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-edit text-primary"></i> Edit Property</h2>
        <a href="listproperty.php" class="btn btn-secondary">Back to Listings</a>
    </div>

    <?php if ($message): ?>
    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm mb-4">
        <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4">
            <form method="POST" class="row g-3">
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
                    <button type="submit" class="btn btn-success px-5 fw-bold shadow-sm">Update Property</button>
                </div>
            </form>
        </div>
    </div>
</div>