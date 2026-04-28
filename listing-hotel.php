<?php
require_once 'confi.php';

if (!isAdmin()) {
    header('Location: login.php');
    exit;
}

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate required fields
        $required_fields = ['hotel_id', 'hotel_name', 'user_name', 'phone', 'email', 'gender', 'booking_type'];
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                die('Missing required field: ' . $field);
            }
        }

        // Handle file upload
        $user_image = '';
        if (isset($_FILES['user_image']) && $_FILES['user_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/bookings/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file_extension = strtolower(pathinfo($_FILES['user_image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($file_extension, $allowed_extensions)) {
                die('Invalid file type. Only JPG, PNG, GIF allowed.');
            }

            // Check file size (max 5MB)
            if ($_FILES['user_image']['size'] > 5 * 1024 * 1024) {
                die('File too large. Maximum 5MB allowed.');
            }

            $filename = uniqid('booking_') . '.' . $file_extension;
            $filepath = $upload_dir . $filename;

            if (move_uploaded_file($_FILES['user_image']['tmp_name'], $filepath)) {
                $user_image = $filename;
            } else {
                die('Failed to upload image.');
            }
        } else {
            die('User image is required.');
        }

        // Insert booking
        $stmt = $pdo->prepare("INSERT INTO bookings (user_name, phone, whatsapp, email, gender, hotel_name, booking_type, user_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['user_name'],
            $_POST['phone'],
            $_POST['whatsapp'] ?? '',
            $_POST['email'],
            $_POST['gender'],
            $_POST['hotel_name'],
            $_POST['booking_type'],
            $user_image
        ]);

        // Success message
        $message = "Thanks for booking " . htmlspecialchars($_POST['hotel_name']) . ", " . htmlspecialchars($_POST['user_name']) . "! Take a bike to the hotel or book a ride via TheRain App.";
        echo "<script>alert('" . addslashes($message) . "'); window.location.href='hotel.php';</script>";
        exit;

    } catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}

// Fetch bookings per night
$stmt_night = $pdo->query("SELECT * FROM bookings WHERE booking_type = 'per_night' ORDER BY created_at DESC");
$bookings_night = $stmt_night->fetchAll(PDO::FETCH_ASSOC);

// Fetch bookings per day
$stmt_day = $pdo->query("SELECT * FROM bookings WHERE booking_type = 'per_day' ORDER BY created_at DESC");
$bookings_day = $stmt_day->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header" style="background-color: var(--brand); color: white;">
                    <h4 class="card-title mb-0"><i class="fas fa-calendar-check me-2"></i>Hotel Bookings Overview</h4>
                </div>
                <div class="card-body">
                    <!-- Bookings Per Night -->
                    <div class="mb-5">
                        <h5 class="mb-3" style="color: var(--indigo); border-bottom: 2px solid var(--brand); padding-bottom: 10px;">
                            <i class="fas fa-moon me-2"></i>Bookings Per Night
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>User Name</th>
                                        <th>Phone</th>
                                        <th>WhatsApp</th>
                                        <th>Email</th>
                                        <th>Gender</th>
                                        <th>Hotel</th>
                                        <th>User Photo</th>
                                        <th>Booking Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($bookings_night)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No night bookings found</td>
                                    </tr>
                                    <?php else: ?>
                                        <?php foreach ($bookings_night as $booking): ?>
                                        <tr>
                                            <td><?= $booking['id'] ?></td>
                                            <td><?= htmlspecialchars($booking['user_name']) ?></td>
                                            <td><?= htmlspecialchars($booking['phone']) ?></td>
                                            <td><?= htmlspecialchars($booking['whatsapp'] ?: 'N/A') ?></td>
                                            <td><?= htmlspecialchars($booking['email']) ?></td>
                                            <td><?= ucfirst(htmlspecialchars($booking['gender'])) ?></td>
                                            <td><?= htmlspecialchars($booking['hotel_name']) ?></td>
                                            <td>
                                                <?php if (!empty($booking['user_image'])): ?>
                                                    <a href="uploads/bookings/<?= htmlspecialchars($booking['user_image']) ?>" target="_blank" class="btn btn-sm btn-info">
                                                        <i class="fas fa-image me-1"></i>View Photo
                                                    </a>
                                                <?php else: ?>
                                                    No photo
                                                <?php endif; ?>
                                            </td>
                                            <td><?= date('M d, Y H:i', strtotime($booking['created_at'])) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Bookings Per Day -->
                    <div>
                        <h5 class="mb-3" style="color: var(--indigo); border-bottom: 2px solid var(--brand); padding-bottom: 10px;">
                            <i class="fas fa-sun me-2"></i>Bookings Per Day
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>User Name</th>
                                        <th>Phone</th>
                                        <th>WhatsApp</th>
                                        <th>Email</th>
                                        <th>Gender</th>
                                        <th>Hotel</th>
                                        <th>User Photo</th>
                                        <th>Booking Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($bookings_day)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No day bookings found</td>
                                    </tr>
                                    <?php else: ?>
                                        <?php foreach ($bookings_day as $booking): ?>
                                        <tr>
                                            <td><?= $booking['id'] ?></td>
                                            <td><?= htmlspecialchars($booking['user_name']) ?></td>
                                            <td><?= htmlspecialchars($booking['phone']) ?></td>
                                            <td><?= htmlspecialchars($booking['whatsapp'] ?: 'N/A') ?></td>
                                            <td><?= htmlspecialchars($booking['email']) ?></td>
                                            <td><?= ucfirst(htmlspecialchars($booking['gender'])) ?></td>
                                            <td><?= htmlspecialchars($booking['hotel_name']) ?></td>
                                            <td>
                                                <?php if (!empty($booking['user_image'])): ?>
                                                    <a href="uploads/bookings/<?= htmlspecialchars($booking['user_image']) ?>" target="_blank" class="btn btn-sm btn-info">
                                                        <i class="fas fa-image me-1"></i>View Photo
                                                    </a>
                                                <?php else: ?>
                                                    No photo
                                                <?php endif; ?>
                                            </td>
                                            <td><?= date('M d, Y H:i', strtotime($booking['created_at'])) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.table th {
    background-color: var(--indigo) !important;
    color: white;
    font-weight: bold;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 191, 255, 0.1);
}

.btn-info {
    background-color: var(--sky);
    border-color: var(--sky);
}

.btn-info:hover {
    background-color: var(--brand);
    border-color: var(--brand);
}
</style>