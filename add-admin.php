<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once 'confi.php';

$message = "";

// 2. CREATE FUNCTIONALITY (Add Admin)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_admin'])) {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
    $region = trim($_POST['region'] ?? '');
    $office_location = trim($_POST['office_location'] ?? '');

    try {
        $stmt = $conn->prepare("INSERT INTO admins (name, username, password, region, office_location, role) VALUES (?, ?, ?, ?, ?, 'admin')");
        $stmt->bind_param('sssss', $name, $username, $password, $region, $office_location);
        
        if ($stmt->execute()) {
            $message = "Admin added successfully!";
        } 
        $stmt->close();
    } catch (Exception $e) {
        $message = "Error adding admin: " . $e->getMessage();
    }
}

// 3. UPDATE FUNCTIONALITY (Edit Admin)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_admin'])) {
    $id = (int)$_POST['admin_id'];
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $region = trim($_POST['region'] ?? '');
    $office_location = trim($_POST['office_location'] ?? '');

    try {
        $stmt = $conn->prepare("UPDATE admins SET name=?, username=?, region=?, office_location=? WHERE id=?");
        $stmt->bind_param('ssssi', $name, $username, $region, $office_location, $id);
        if ($stmt->execute()) {
            $message = "Admin updated successfully!";
        }
        $stmt->close();
    } catch (Exception $e) {
        $message = "Update failed: " . $e->getMessage();
    }
}

// 4. DELETE FUNCTIONALITY
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM admins WHERE id = ? AND role != 'super_admin'");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $message = "Admin deleted successfully!";
    $stmt->close();
}

// 5. READ FUNCTIONALITY (Fetch Data)
$admins_result = $conn->query("SELECT * FROM admins ORDER BY id DESC");
$admins = $admins_result->fetch_all(MYSQLI_ASSOC);
?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-users-cog text-primary"></i> Admin Management</h2>
        <button class="btn btn-primary shadow-sm" onclick="toggleForm()">
            <i class="fas fa-user-plus"></i> Add New Admin
        </button>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-info alert-dismissible fade show"><?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- TABLE -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Name</th>
                            <th>Username</th>
                            <th>Region</th>
                            <th>Location</th>
                            <th>Role</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td class="ps-3 fw-bold"><?= htmlspecialchars($admin['name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($admin['username']) ?></td>
                            <td><span class="badge bg-secondary opacity-75"><?= htmlspecialchars($admin['region']) ?></span></td>
                            <td class="text-muted small"><?= htmlspecialchars($admin['office_location'] ?? 'N/A') ?></td>
                            <td><span class="badge <?= ($admin['role'] == 'super_admin') ? 'bg-danger' : 'bg-primary' ?>"><?= ucfirst($admin['role']) ?></span></td>
                            <td class="text-end pe-3">
                                <button class="btn btn-sm btn-outline-warning" onclick='openEditModal(<?= json_encode($admin) ?>)'><i class="fas fa-edit"></i></button>
                                <?php if($admin['role'] != 'super_admin'): ?>
                                <a href="?page=add-admin&delete=<?= $admin['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this admin?')"><i class="fas fa-trash"></i></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ADD FORM -->
    <div class="card mt-4 shadow border-0" id="adminForm" style="display: none;">
        <div class="card-header bg-primary text-white fw-bold">Add New Administrator</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-6"><label>Full Name</label><input type="text" name="name" class="form-control" required></div>
                <div class="col-md-6"><label>Username</label><input type="text" name="username" class="form-control" required></div>
                <div class="col-md-6"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                <div class="col-md-6"><label>Region</label>
                   <select name="region" class="form-select" required>
    <option value="" disabled selected>Select Region</option>
    <option value="Adamawa">Adamawa</option>
    <option value="Centre">Centre</option>
    <option value="East">East</option>
    <option value="Far North">Far North</option>
    <option value="Littoral">Littoral</option>
    <option value="North">North</option>
    <option value="Northwest">Northwest</option>
    <option value="South">South</option>
    <option value="Southwest">Southwest</option>
    <option value="West">West</option>
</select>
                </div>
                <div class="col-12"><label>Office Location</label><input type="text" name="office_location" class="form-control" placeholder="Specific street/building" required></div>
                <div class="col-12 text-end">
                    <button type="button" class="btn btn-light" onclick="toggleForm()">Cancel</button>
                    <button type="submit" name="add_admin" class="btn btn-success px-4">Create Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5>Edit Administrator</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3">
                <input type="hidden" name="admin_id" id="edit_id">
                <div class="col-12"><label>Full Name</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
                <div class="col-12"><label>Username</label><input type="text" name="username" id="edit_username" class="form-control" required></div>
                <div class="col-12"><label>Region</label>
                    <select name="region" class="form-select" required>
    <option value="" disabled selected>Select Region</option>
    <option value="Adamawa">Adamawa</option>
    <option value="Centre">Centre</option>
    <option value="East">East</option>
    <option value="Far North">Far North</option>
    <option value="Littoral">Littoral</option>
    <option value="North">North</option>
    <option value="Northwest">Northwest</option>
    <option value="South">South</option>
    <option value="Southwest">Southwest</option>
    <option value="West">West</option>
</select>
                </div>
                <div class="col-12"><label>Office Location</label><input type="text" name="office_location" id="edit_office_location" class="form-control" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" name="update_admin" class="btn btn-warning">Update Admin</button>
            </div>
        </form>
    </div>
</div>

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
</script>
