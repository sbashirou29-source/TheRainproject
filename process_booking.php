<?php
require_once 'confi.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    // Validate required fields
    $required_fields = ['hotel_id', 'hotel_name', 'user_name', 'phone', 'email', 'gender', 'booking_type'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['success' => false, 'message' => 'Missing required field: ' . $field]);
            exit;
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
            echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF allowed.']);
            exit;
        }

        // Check file size (max 5MB)
        if ($_FILES['user_image']['size'] > 5 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'File too large. Maximum 5MB allowed.']);
            exit;
        }

        $filename = uniqid('booking_') . '.' . $file_extension;
        $filepath = $upload_dir . $filename;

        if (move_uploaded_file($_FILES['user_image']['tmp_name'], $filepath)) {
            $user_image = $filename;
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to upload image.']);
            exit;
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'User image is required.']);
        exit;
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

    echo json_encode([
        'success' => true,
        'message' => 'Booking submitted successfully',
        'user_name' => $_POST['user_name'],
        'hotel_name' => $_POST['hotel_name']
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>