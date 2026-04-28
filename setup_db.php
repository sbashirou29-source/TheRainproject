<?php
require_once 'confi.php';

try {
    $sql = file_get_contents('database_setup.sql');
    $pdo->exec($sql);
    echo "Database setup complete!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>