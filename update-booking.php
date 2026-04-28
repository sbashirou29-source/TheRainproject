<?php
require_once 'confi.php';

if (!isAdmin()) {
    header('Location: login.php');
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action'])) {
            if ($_POST['action'] === 'add') {
                // Handle file uploads
                $images = [];
                for ($i = 1; $i <= 4; $i++) {
                    if (isset($_FILES['img'.$i]) && $_FILES['img'.$i]['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = 'uploads/hotels/';
                        if (!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0755, true);
                        }

                        $file_extension = strtolower(pathinfo($_FILES['img'.$i]['name'], PATHINFO_EXTENSION));
                        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

                        if (in_array($file_extension, $allowed_extensions)) {
                            $filename = uniqid('hotel_') . '_' . $i . '.' . $file_extension;
                            $filepath = $upload_dir . $filename;

                            if (move_uploaded_file($_FILES['img'.$i]['tmp_name'], $filepath)) {
                                $images['img'.$i] = $filename;
                            }
                        }
                    }
                }

                // Insert hotel
                $stmt = $pdo->prepare("INSERT INTO hotels (name, location, price_night, price_day, img1, img2, img3, img4) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $_POST['name'],
                    $_POST['location'] ?: 'Bamenda, Cameroon',
                    $_POST['price_night'],
                    $_POST['price_day'],
                    $images['img1'] ?? null,
                    $images['img2'] ?? null,
                    $images['img3'] ?? null,
                    $images['img4'] ?? null
                ]);

            } elseif ($_POST['action'] === 'edit') {
                // Handle file uploads for edit
                $images = [];
                for ($i = 1; $i <= 4; $i++) {
                    if (isset($_FILES['img'.$i]) && $_FILES['img'.$i]['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = 'uploads/hotels/';
                        if (!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0755, true);
                        }

                        $file_extension = strtolower(pathinfo($_FILES['img'.$i]['name'], PATHINFO_EXTENSION));
                        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

                        if (in_array($file_extension, $allowed_extensions)) {
                            $filename = uniqid('hotel_') . '_' . $i . '.' . $file_extension;
                            $filepath = $upload_dir . $filename;

                            if (move_uploaded_file($_FILES['img'.$i]['tmp_name'], $filepath)) {
                                $images['img'.$i] = $filename;
                            }
                        }
                    }
                }

                // Update hotel
                $stmt = $pdo->prepare("UPDATE hotels SET name = ?, location = ?, price_night = ?, price_day = ? WHERE id = ?");
                $stmt->execute([
                    $_POST['name'],
                    $_POST['location'] ?: 'Bamenda, Cameroon',
                    $_POST['price_night'],
                    $_POST['price_day'],
                    $_POST['id']
                ]);

                // Update images if new ones uploaded
                if (!empty($images)) {
                    $update_parts = [];
                    $params = [];
                    foreach ($images as $key => $value) {
                        $update_parts[] = "$key = ?";
                        $params[] = $value;
                    }
                    $params[] = $_POST['id'];

                    $stmt = $pdo->prepare("UPDATE hotels SET " . implode(', ', $update_parts) . " WHERE id = ?");
                    $stmt->execute($params);
                }

            } elseif ($_POST['action'] === 'delete') {
                $stmt = $pdo->prepare("DELETE FROM hotels WHERE id = ?");
                $stmt->execute([$_POST['id']]);
            }
        }

        header('Location: Dashboard.php?page=update-booking');
        exit;

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Fetch all hotels
$stmt = $pdo->query("SELECT * FROM hotels ORDER BY created_at DESC");
$hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header" style="background-color: var(--brand); color: white;">
                    <h4 class="card-title mb-0"><i class="fas fa-hotel me-2"></i>Hotel Management</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <!-- Add New Hotel Button -->
                    <button class="btn mb-3" style="background-color: var(--brand); color: white;" onclick="toggleForm()">
                        <i class="fas fa-plus me-2"></i>Add New Hotel
                    </button>

                    <!-- Add/Edit Form -->
                    <div id="hotelForm" style="display: none;">
                        <div class="card">
                            <div class="card-header">
                                <h5 id="formTitle">Add New Hotel</h5>
                            </div>
                            <div class="card-body">
                                <form id="hotelFormData" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="id" id="hotelId">

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">Hotel Name *</label>
                                            <input type="text" class="form-control" id="name" name="name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="location" class="form-label">Location</label>
                                            <input type="text" class="form-control" id="location" name="location" value="Bamenda, Cameroon">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="price_night" class="form-label">Price Per Night (FCFA) *</label>
                                            <input type="number" class="form-control" id="price_night" name="price_night" step="0.01" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="price_day" class="form-label">Price Per Day (FCFA) *</label>
                                            <input type="number" class="form-control" id="price_day" name="price_day" step="0.01" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label for="img1" class="form-label">Image 1 *</label>
                                            <input type="file" class="form-control" id="img1" name="img1" accept="image/*" required>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="img2" class="form-label">Image 2</label>
                                            <input type="file" class="form-control" id="img2" name="img2" accept="image/*">
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="img3" class="form-label">Image 3</label>
                                            <input type="file" class="form-control" id="img3" name="img3" accept="image/*">
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="img4" class="form-label">Image 4</label>
                                            <input type="file" class="form-control" id="img4" name="img4" accept="image/*">
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn" style="background-color: var(--brand); color: white;">
                                            <i class="fas fa-save me-2"></i>Save Hotel
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="toggleForm()">
                                            <i class="fas fa-times me-2"></i>Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Hotels List -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Location</th>
                                    <th>Price/Night</th>
                                    <th>Price/Day</th>
                                    <th>Images</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($hotels as $hotel): ?>
                                <tr>
                                    <td><?= $hotel['id'] ?></td>
                                    <td><?= htmlspecialchars($hotel['name']) ?></td>
                                    <td><?= htmlspecialchars($hotel['location']) ?></td>
                                    <td>FCFA <?= number_format($hotel['price_night'], 2) ?></td>
                                    <td>FCFA <?= number_format($hotel['price_day'], 2) ?></td>
                                    <td>
                                        <?php
                                        $image_count = 0;
                                        for ($i = 1; $i <= 4; $i++) {
                                            if (!empty($hotel['img'.$i])) $image_count++;
                                        }
                                        echo $image_count . '/4 images';
                                        ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning me-1" onclick="editHotel(<?= $hotel['id'] ?>)">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteHotel(<?= $hotel['id'] ?>, '<?= htmlspecialchars($hotel['name']) ?>')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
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
</div>

<script>
function toggleForm() {
    const form = document.getElementById('hotelForm');
    const isVisible = form.style.display !== 'none';
    form.style.display = isVisible ? 'none' : 'block';

    if (!isVisible) {
        document.getElementById('formTitle').textContent = 'Add New Hotel';
        document.getElementById('hotelFormData').reset();
        document.getElementById('hotelId').value = '';
        document.querySelector('input[name="action"]').value = 'add';
        // Make image 1 required for add
        document.getElementById('img1').required = true;
        // Scroll to the form
        document.getElementById('hotelForm').scrollIntoView({ behavior: 'smooth' });
    }
}

function editHotel(id) {
    fetch(`get_hotel_data.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('formTitle').textContent = 'Edit Hotel';
                document.getElementById('hotelId').value = data.hotel.id;
                document.getElementById('name').value = data.hotel.name;
                document.getElementById('location').value = data.hotel.location;
                document.getElementById('price_night').value = data.hotel.price_night;
                document.getElementById('price_day').value = data.hotel.price_day;
                document.querySelector('input[name="action"]').value = 'edit';
                // Make image 1 not required for edit
                document.getElementById('img1').required = false;

                document.getElementById('hotelForm').style.display = 'block';
                document.getElementById('hotelForm').scrollIntoView({ behavior: 'smooth' });
            } else {
                alert('Error loading hotel data');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
}

function deleteHotel(id, name) {
    if (confirm(`Are you sure you want to delete "${name}"?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function showModal() {
    document.getElementById('hotelModal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('hotelModal').style.display = 'none';
}

</script>