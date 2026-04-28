<?php
require_once 'confi.php'; 

// Initialize variables
$success = false;
$error = '';
$upload_dir = 'uploads/agents/';

// Create uploads directory if it doesn't exist
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Use 'hfinder' to match your previous database setup
        $conn = new mysqli('localhost', 'root', '', 'hfinder'); 
        
        if ($conn->connect_error) {
            throw new Exception('Database connection failed: ' . $conn->connect_error);
        }

        // Validate and sanitize inputs
        $name = trim($_POST['name'] ?? '');
        $region = trim($_POST['region'] ?? '');
        $town = trim($_POST['town'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $whatsapp = trim($_POST['whatsapp'] ?? '');
        $message = trim($_POST['message'] ?? '');

        // Validation
        if (empty($name) || empty($region) || empty($town) || empty($phone)) {
            throw new Exception('Required fields are missing!');
        }

        // Handle file upload
        $image_name = null;
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['profile_image'];
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($file_ext, $allowed_extensions)) {
                throw new Exception('Invalid file type. Only JPG, PNG, and GIF allowed.');
            }

            $image_name = 'agent_' . time() . '.' . $file_ext;
            if (!move_uploaded_file($file['tmp_name'], $upload_dir . $image_name)) {
                throw new Exception('Failed to upload image.');
            }
        }

        // Prepare SQL - Ensure table 'agent_requests' exists with these exact columns
        $stmt = $conn->prepare("INSERT INTO agent_requests (name, image, region, town, phone, whatsapp, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        if (!$stmt) {
            throw new Exception('Prepare failed: ' . $conn->error);
        }

        $stmt->bind_param('sssssss', $name, $image_name, $region, $town, $phone, $whatsapp, $message);

        if ($stmt->execute()) {
            $success = true;
            // Use a redirect to prevent form resubmission on refresh
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=success");
            exit;
        } else {
            throw new Exception('Execute failed: ' . $stmt->error);
        }

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Check for success message from redirect
if (isset($_GET['status']) && $_GET['status'] === 'success') {
    $success = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register as Agent - Apex Digital Homefinders</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            width: 100%;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            overflow: hidden;
            border-top: 4px solid var(--sky);
        }

        .form-header {
            background: linear-gradient(135deg, var(--sky), var(--brand));
            color: white;
            padding: 30px;
            text-align: center;
        }

        .form-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .form-header p {
            opacity: 0.9;
            font-size: 1rem;
        }

        .form-body {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--indigo);
        }

        input[type="text"],
        input[type="tel"],
        input[type="email"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--sky);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #f5f5f5;
            border: 2px dashed var(--brand);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-input-label:hover {
            background: rgba(0, 191, 255, 0.1);
            border-color: var(--sky);
        }

        .file-input-label i {
            margin-right: 10px;
            font-size: 1.5rem;
            color: var(--sky);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-row .form-group {
            margin-bottom: 0;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--sky), var(--brand));
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(14, 165, 233, 0.3);
        }

        button:active {
            transform: translateY(0);
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideIn 0.3s ease;
        }

        .alert i {
            font-size: 1.3rem;
        }

        .alert-success {
            background: rgba(33, 141, 48, 0.1);
            color: var(--accent);
            border-left: 4px solid var(--accent);
        }

        .alert-error {
            background: rgba(255, 77, 77, 0.1);
            color: #e74c3c;
            border-left: 4px solid #e74c3c;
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

        .required {
            color: #e74c3c;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-body {
                padding: 25px;
            }

            .form-header h1 {
                font-size: 1.5rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }

        footer {
            text-align: center;
            margin-top: 30px;
            color: var(--muted);
            font-size: 0.9rem;
        }

        a {
            color: var(--sky);
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-card">
        <div class="form-header">
            <h1>Join Our Team</h1>
            <p>Become an Agent at Apex Digital Homefinders</p>
        </div>

        <div class="form-body">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Application Submitted!</strong>
                        <p>Thank you for your interest. We will review your application and contact you shortly.</p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">

                <!-- Full Name -->
                <div class="form-group">
                    <label for="name">Full Name <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        placeholder="Enter your full name" 
                        required
                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    >
                </div>

                <!-- Profile Image -->
                <div class="form-group">
                    <label>Profile Image</label>
                    <div class="file-input-wrapper">
                        <input 
                            type="file" 
                            id="profile_image" 
                            name="profile_image" 
                            accept="image/*"
                        >
                        <label for="profile_image" class="file-input-label">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Click or drag to upload your profile picture (Max 5MB)</span>
                        </label>
                    </div>
                </div>

                <!-- Region and Town -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="region">Region <span class="required">*</span></label>
                        <input 
                            type="text" 
                            id="region" 
                            name="region" 
                            placeholder="e.g., North West" 
                            required
                            value="<?php echo htmlspecialchars($_POST['region'] ?? ''); ?>"
                        >
                    </div>
                    <div class="form-group">
                        <label for="town">Town <span class="required">*</span></label>
                        <input 
                            type="text" 
                            id="town" 
                            name="town" 
                            placeholder="e.g., Bamenda" 
                            required
                            value="<?php echo htmlspecialchars($_POST['town'] ?? ''); ?>"
                        >
                    </div>
                </div>

                <!-- Phone and WhatsApp -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required">*</span></label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            placeholder="+237-6XX-XXX-XXX" 
                            required
                            value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                        >
                    </div>
                    <div class="form-group">
                        <label for="whatsapp">WhatsApp Number <span class="required">*</span></label>
                        <input 
                            type="tel" 
                            id="whatsapp" 
                            name="whatsapp" 
                            placeholder="+237-6XX-XXX-XXX" 
                            required
                            value="<?php echo htmlspecialchars($_POST['whatsapp'] ?? ''); ?>"
                        >
                    </div>
                </div>

                <!-- Message -->
                <div class="form-group">
                    <label for="message">Tell Us About Yourself</label>
                    <textarea 
                        id="message" 
                        name="message" 
                        placeholder="Share your experience, specialties, and why you want to join our team..."
                    ><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit">
                    <i class="fas fa-paper-plane"></i>
                    Submit Application
                </button>

            </form>
        </div>
    </div>

    <footer>
        <p>Already registered? <a href="index.php">Go back home</a></p>
    </footer>
</div>

<script>
    // File input label click
    document.getElementById('profile_image').addEventListener('change', function(e) {
        const label = document.querySelector('.file-input-label span');
        if (this.files.length > 0) {
            label.textContent = '✓ ' + this.files[0].name + ' selected';
        }
    });

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const region = document.getElementById('region').value.trim();
        const town = document.getElementById('town').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const whatsapp = document.getElementById('whatsapp').value.trim();

        if (!name || !region || !town || !phone || !whatsapp) {
            e.preventDefault();
            alert('Please fill in all required fields');
        }
    });
</script>

</body>
</html>
