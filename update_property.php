<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once 'confi.php';

// // 1. Database Connection
$conn = new mysqli('localhost', 'root', '', 'hfinder');
if ($conn->connect_error) { 
    die('Connection failed: ' . $conn->connect_error); 
}

$message = "";

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $title = trim($_POST['title']);
    $price = (float)$_POST['price_fr'];
    $location = trim($_POST['location']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE property SET title=?, price_fr=?, location=?, status=? WHERE id=?");
    $stmt->bind_param('sdssi', $title, $price, $location, $status, $id);
    if ($stmt->execute()) {
        // Redirect to Dashboard after successful update
        header('Location: Dashboard.php?updated=1');
        exit;
    } else {
        $message = "❌ Error updating property: " . $stmt->error;
    }
    $stmt->close();
} else {
    header('Location: Dashboard.php');
    exit;
}
?>