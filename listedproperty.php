<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once 'confi.php';

// // 1. Database Connection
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

    $stmt = $conn->prepare("INSERT INTO properties (title, type, price_fr, location, region, town, quarter, category, description, bedrooms, land_unit, status, img1, img2, img3, img4, img5, img6, img7) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param('ssdssssssisssssssss', 
        $title, $type, $price, $location, $region, $town, $quarter, $category, 
        $description, $bedrooms, $land_unit, $status,
        $img[1], $img[2], $img[3], $img[4], $img[5], $img[6], $img[7]
    );

    if ($stmt->execute()) { 
        echo "<script>window.location.href='Dashboard.php?page=listedproperty&success=1';</script>";
        exit();
    } else { 
        $message = "❌ Error: " . $stmt->error; 
    }
    $stmt->close();
}

// 3. UPDATE FUNCTIONALITY
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_property'])) {
    $id = (int)$_POST['property_id'];
    $title = trim($_POST['title']);
    $price = (float)$_POST['price_fr'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE properties SET title=?, price_fr=?, status=? WHERE id=?");
    $stmt->bind_param('sdsi', $title, $price, $status, $id);
    if ($stmt->execute()) { 
        echo "<script>window.location.href='Dashboard.php?page=listedproperty&updated=1';</script>";
        exit();
    }
    $stmt->close();
}

// 4. DELETE FUNCTIONALITY
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM properties WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) { 
        echo "<script>window.location.href='Dashboard.php?page=listedproperty&deleted=1';</script>";
        exit();
    }
    $stmt->close();
}

// Handle Messages
if (isset($_GET['success'])) $message = "✅ Property successfully listed!";
if (isset($_GET['updated'])) $message = "✅ Listing updated successfully!";
if (isset($_GET['deleted'])) $message = "🗑️ Property removed successfully!";

$properties = $conn->query("SELECT * FROM properties ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
?>

<style>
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

.hidden {
    display: none;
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

<div class="container-fluid mt-4 pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-city text-primary"></i> Property Inventory</h2>
        <button class="btn btn-primary shadow-sm" onclick="openPropertyModal()">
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
                            <button class="btn btn-sm btn-outline-warning" onclick="openEdit(<?= $prop['id'] ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="?page=listedproperty&delete=<?= $prop['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Permanently remove this listing?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<!-- EDIT SECTION CONTAINER -->
<div id="editSection" style="display: none;"></div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editPropModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold">Quick Edit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <input type="hidden" name="property_id" id="edit_id">
                <div class="col-12"><label class="fw-bold small">Title</label><input type="text" name="title" id="edit_title" class="form-control" required></div>
                <div class="col-12"><label class="fw-bold small">Price (Frs)</label><input type="number" name="price_fr" id="edit_price" class="form-control" required></div>
                <div class="col-12"><label class="fw-bold small">Status</label>
                    <select name="status" id="edit_status" class="form-select">
                        <option value="available">Available</option>
                        <option value="sold">Sold</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="update_property" class="btn btn-primary w-100 fw-bold">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- GLOBAL MODAL CONTAINER -->
<div id="globalModalContainer" class="modal-backdrop hidden" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <button id="closeModalBtn" class="modal-close" type="button" aria-label="Close modal">&times;</button>

        <section id="propertyFormSection" class="modal-panel hidden">
            <h2 class="modal-title">List New Property</h2>
            <?php include 'property_form.php'; ?>
        </section>
    </div>
</div>

<script>
function openPropertyModal() {
    const modal = document.getElementById('globalModalContainer');
    const propertyPanel = document.getElementById('propertyFormSection');
    if (modal && propertyPanel) {
        propertyPanel.classList.remove('hidden');
        propertyPanel.classList.add('active');
        modal.classList.add('active');
        modal.setAttribute('aria-hidden', 'false');
    }
}

function closeModal() {
    const modal = document.getElementById('globalModalContainer');
    const propertyPanel = document.getElementById('propertyFormSection');
    if (modal && propertyPanel) {
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
        propertyPanel.classList.remove('active');
        propertyPanel.classList.add('hidden');
    }
}

// Initialize modal event listeners
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('globalModalContainer');
    const closeModalBtn = document.getElementById('closeModalBtn');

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
});

function openEditModal(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_title').value = data.title;
    document.getElementById('edit_price').value = data.price_fr;
    document.getElementById('edit_status').value = data.status || 'available';
    new bootstrap.Modal(document.getElementById('editPropModal')).show();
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
