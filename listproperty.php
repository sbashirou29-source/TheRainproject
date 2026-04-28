<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once 'confi.php';

// 1. Database Connection
// $conn = new mysqli('localhost', 'root', '', 'hfinder');
// if ($conn->connect_error) { 
//     die('Connection failed: ' . $conn->connect_error); 
// }

$message = "";

// 2. CREATE FUNCTIONALITY (Add Property)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_property'])) {
    $title = trim($_POST['title']);
    $category = $_POST['category'];
    $type = trim($_POST['type'] ?? 'General');
    $bedrooms = (int)$_POST['bedrooms'];
    $town = trim($_POST['town']);
    $region = trim($_POST['region']);
    $quarter = trim($_POST['quarter']);
    $location = $quarter . ", " . $town; 
    $price = (float)$_POST['price_fr'];
    $land_unit = trim($_POST['land_unit'] ?? 'N/A');
    $description = trim($_POST['description']);
    $status = 'available';

    // Handle 7 image uploads
    $img = array_fill(1, 7, null);
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

    for ($i = 1; $i <= 7; $i++) {
        $file_key = "image$i";
        if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] == 0) {
            $file_ext = pathinfo($_FILES[$file_key]["name"], PATHINFO_EXTENSION);
            $file_name = time() . "_prop" . $i . "_" . uniqid() . "." . $file_ext;
            if (move_uploaded_file($_FILES[$file_key]['tmp_name'], $target_dir . $file_name)) {
                $img[$i] = $file_name;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO property (title, price_fr, location, region, town, quarter, category, description, bedrooms, land_unit, status, img1, img2, img3, img4, img5, img6, img7) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        $message = "❌ Prepare failed: " . $conn->error;
    } else {
        $stmt->bind_param('sdssssssisssssssss', 
            $title, $price, $location, $region, $town, $quarter, $category, 
            $description, $bedrooms, $land_unit, $status,
            $img[1], $img[2], $img[3], $img[4], $img[5], $img[6], $img[7]
        );

        if ($stmt->execute()) { 
            header('Location: Dashboard?success=1');
            exit();
        } else { 
            $message = "❌ Error: " . $stmt->error; 
        }
        $stmt->close();
    }
}

// 3. DELETE FUNCTIONALITY
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM property WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) { 
        header('Location: Dashboard?deleted=1');
        exit();
    }
    $stmt->close();
}

// Handle Messages
if (isset($_GET['success'])) $message = "✅ Property successfully listed!";
if (isset($_GET['updated'])) $message = "✅ Listing updated successfully!";
if (isset($_GET['deleted'])) $message = "🗑️ Property removed successfully!";

$properties = $conn->query("SELECT * FROM property ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
?>

<div class="container-fluid mt-4 pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-city text-primary"></i> Property Inventory</h2>
        <button class="btn btn-primary shadow-sm" onclick="togglePropertyForm()">
            <i class="fas fa-plus-circle"></i> List New Property
        </button>
    </div>

    <?php if ($message): ?>
    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm mb-4">
        <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- PROPERTIES TABLE -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-dark text-white">
                    <tr>
                        <th class="ps-3">Image</th>
                        <th>Property & Description</th>
                        <th>Price/Unit</th>
                        <th>Location Details</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($properties as $prop): ?>
                    <tr>
                        <td class="ps-3">
                            <img src="uploads/<?= $prop['img1'] ?: 'default.jpg' ?>" class="rounded" style="width: 50px; height: 40px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold text-primary"><?= htmlspecialchars($prop['title']) ?></div>
                            <small class="text-muted text-truncate d-inline-block" style="max-width: 150px;"><?= htmlspecialchars($prop['description']) ?></small>
                        </td>
                        <td>
                            <div class="fw-bold"><?= number_format($prop['price_fr']) ?> <small>XAF</small></div>
                            <small class="text-info"><?= htmlspecialchars($prop['land_unit'] ?: 'N/A') ?></small>
                        </td>
                        <td>
                            <div class="small fw-bold"><?= htmlspecialchars($prop['quarter']) ?>, <?= htmlspecialchars($prop['town']) ?></div>
                            <small class="badge bg-light text-dark border"><?= htmlspecialchars($prop['region']) ?></small>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-<?= ($prop['status'] == 'available') ? 'success' : 'secondary' ?>">
                                <?= ucfirst($prop['status'] ?? 'available') ?>
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <button onclick="openEdit(<?= $prop['id'] ?>)" class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="delete_property.php?id=<?= $prop['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Permanently remove this listing?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- EDIT FORM CONTAINER -->
    <div id="editSection" style="display: none;"></div>

    <!-- ORIGINAL ADD PROPERTY FORM -->
    <div class="card mt-4 shadow border-0 rounded-3" id="propertyForm" style="display: none;">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0 fw-bold"><i class="fas fa-upload me-2"></i> Register New Property</h5>
        </div>
        <div class="card-body p-4">
            <form method="POST" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Property Title *</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. 5 Bedroom Duplex" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Property Type</label>
                    <input type="text" name="type" class="form-control" placeholder="e.g. Duplex, Studio">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Category *</label>
                    <select name="category" class="form-select" required>
                        <option value="House">House</option>
                        <option value="Apartment">Apartment</option>
                        <option value="Land">Land</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Bedrooms</label>
                    <input type="number" name="bedrooms" class="form-control" value="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Town *</label>
                    <input type="text" name="town" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Region *</label>
                    <input type="text" name="region" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Quarter *</label>
                    <input type="text" name="quarter" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Price (XAF) *</label>
                    <input type="number" name="price_fr" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Land Unit</label>
                    <input type="text" name="land_unit" class="form-control" placeholder="e.g. 500 sqm">
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Property Description</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>
                <div class="col-12 mt-4">
                    <h6 class="fw-bold border-bottom pb-2 mb-3 text-primary">Upload Gallery (Select up to 7 Images)</h6>
                    <div class="row g-2">
                        <?php for($k=1; $k<=7; $k++): ?>
                        <div class="col-md-3">
                            <label class="small text-muted">Image <?= $k ?></label>
                            <input type="file" name="image<?= $k ?>" class="form-control form-control-sm" accept="image/*">
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="col-12 text-end mt-4 pt-3 border-top">
                    <button type="button" class="btn btn-light me-2" onclick="togglePropertyForm()">Cancel</button>
                    <button type="submit" name="add_property" class="btn btn-success px-5 fw-bold shadow-sm">Publish Property</button>
                </div>
            </form>
        </div>
    </div>

</div>
