<?php
require_once 'confi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $property_id = (int)$_POST['property_id'];
    $name = htmlspecialchars($_POST['custName']);
    $phone = htmlspecialchars($_POST['custPhone']);
    $move_in_date = $_POST['moveInDate'];

    // 1. Fetch property title for the WhatsApp message
    $stmt = $pdo->prepare("SELECT title, quarter FROM properties WHERE id = ?");
    $stmt->execute([$property_id]);
    $p = $stmt->fetch();

    if ($p) {
        // 2. Save to database
        $ins = $pdo->prepare("INSERT INTO property_requests (property_id, customer_name, customer_phone, move_in_date) VALUES (?, ?, ?, ?)");
        $ins->execute([$property_id, $name, $phone, $move_in_date]);

        // 3. Prepare WhatsApp Message
        $message = urlencode("Hello! My name is $name. I am interested in '{$p['title']}' in {$p['quarter']}. My phone is +237 $phone and I plan to move in on $move_in_date.");
        
        // 4. Redirect to WhatsApp (Change the phone number to your business number)
        header("Location: https://wa.me");
        exit;
    } else {
        header("Location: index.php");
        exit;
    }
}
?>
