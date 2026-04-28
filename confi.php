<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$db   = 'hfinder';
$user = 'root'; 
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    // FIXED: Removed extra arguments $user and $pass from here
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Hardcoded Admin Credentials
$admin_name = "El bashire";
$admin_pass = "mouhamed72$";

// Centralized Helper Function
if (!function_exists('isAdmin')) {
    function isAdmin() {
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }
}

if (isset($_GET['action'])) {
    if ($_GET['action'] == 'search') {
        // Run SQL query based on POST data
        // If results exist, return json_encode($results);
        // If no results, return json_encode([]);
        exit;
    }
}
?>
