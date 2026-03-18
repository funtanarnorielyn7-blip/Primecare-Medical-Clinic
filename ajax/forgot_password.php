<?php
require '../config/database.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $email = $_POST['email'];

    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 0){
        echo "Email not found";
        exit;
    }

    // Generate token
    $token = bin2hex(random_bytes(50));
    $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

    // Save token
    $update = $conn->prepare("UPDATE users SET reset_token=?, token_expiry=? WHERE email=?");
    $update->bind_param("sss", $token, $expiry, $email);
    $update->execute();

    // Reset link (LOCAL TEST)
    $link = "http://localhost/yourproject/reset_password.php?token=$token";

    echo "Reset link: $link"; // later replace with email sending
}
?>