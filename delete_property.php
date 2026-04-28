<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }


require_once 'confi.php';

// 1. Database Connection
$conn = new mysqli('localhost', 'root', '', 'hfinder');
if ($conn->connect_error) { 
    die('Connection failed: ' . $conn->connect_error); 
}

// Check if id is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: Dashboard.php?page=listproperty');
    exit;
}

$id = (int)$_GET['id'];

// Delete property
$stmt = $conn->prepare("DELETE FROM property WHERE id = ?");
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    header('Location: listproperty.php?deleted=1');
    exit;
} else {
    // If delete fails, redirect with error
    header('Location: listproperty.php?error=delete_failed');
    exit;
}
$stmt->close();
$conn->close();
?>